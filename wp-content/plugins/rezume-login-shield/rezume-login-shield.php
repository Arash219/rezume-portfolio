<?php
/**
 * Plugin Name: Rezume Login Shield
 * Plugin URI:  https://arash-h.ir/
 * Description: محافظت سبک و بومی از صفحه ورود وردپرس در برابر ربات‌ها (چالش ریاضی فارسی/انگلیسی، Honeypot، محدودیت نرخ تلاش ناموفق و مسدودسازی XML-RPC بدون نیاز به کلید API خارجی).
 * Version:     1.0.0
 * Author:      Arash Helaleh
 * Text Domain: rezume-login-shield
 *
 * @package Rezume_Login_Shield
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

define( 'RLS_VERSION', '1.0.0' );

final class Rezume_Login_Shield {

	const MAX_ATTEMPTS   = 8;
	const LOCKOUT_WINDOW = 900; // 15 minutes.
	const TOKEN_TTL      = 900; // 15 minutes.

	/**
	 * Register hooks.
	 */
	public static function init() {
		add_filter( 'xmlrpc_enabled', '__return_false' );
		add_action( 'login_form', array( __CLASS__, 'render_challenge_fields' ) );
		add_action( 'login_enqueue_scripts', array( __CLASS__, 'enqueue_login_styles' ) );
		add_filter( 'authenticate', array( __CLASS__, 'verify_login_request' ), 30, 3 );
		add_action( 'wp_login_failed', array( __CLASS__, 'record_failed_attempt' ) );
		add_action( 'wp_login', array( __CLASS__, 'clear_failed_attempts' ), 10, 2 );
	}

	/**
	 * Convert Persian/Arabic numerals to ASCII 0-9.
	 *
	 * @param string $value Raw user input.
	 * @return string
	 */
	private static function to_ascii_digits( $value ) {
		$fa = array( '۰', '۱', '۲', '۳', '۴', '۵', '۶', '۷', '۸', '۹' );
		$ar = array( '٠', '١', '٢', '٣', '٤', '٥', '٦', '٧', '٨', '٩' );
		$en = array( '0', '1', '2', '3', '4', '5', '6', '7', '8', '9' );

		return str_replace( array_merge( $fa, $ar ), array_merge( $en, $en ), (string) $value );
	}

	/**
	 * Build hashed transient key for current client IP.
	 *
	 * @return string
	 */
	private static function get_rate_key() {
		$ip = isset( $_SERVER['REMOTE_ADDR'] ) ? sanitize_text_field( wp_unslash( $_SERVER['REMOTE_ADDR'] ) ) : 'unknown';
		return 'rls_fail_' . substr( wp_hash( $ip, 'nonce' ), 0, 20 );
	}

	/**
	 * Sign challenge answer + expiry timestamp using WordPress salt.
	 *
	 * @param int $answer  Expected integer answer.
	 * @param int $expires Expiration Unix timestamp.
	 * @return string
	 */
	private static function sign_challenge( $answer, $expires ) {
		$payload = (int) $answer . '|' . (int) $expires;
		return hash_hmac( 'sha256', $payload, wp_salt( 'nonce' ) );
	}

	/**
	 * Add subtle styling for the anti-bot box on wp-login.php.
	 */
	public static function enqueue_login_styles() {
		$css = '
			.rls-hp-wrap { position: absolute !important; left: -9999px !important; width: 1px !important; height: 1px !important; overflow: hidden !important; }
			.rls-challenge-box { margin: 0 0 16px; padding: 12px 14px; border: 1px solid #dcdcde; border-radius: 6px; background: #f6f7f7; }
			.rls-challenge-box label { display: block; margin-bottom: 6px; font-weight: 600; font-size: 13px; }
			.rls-challenge-box input { width: 100%; font-size: 16px; padding: 6px 10px; box-sizing: border-box; direction: ltr; text-align: left; }
		';
		wp_add_inline_style( 'login', $css );
	}

	/**
	 * Render Honeypot + signed single-digit Math CAPTCHA on wp-login.php.
	 */
	public static function render_challenge_fields() {
		$a       = wp_rand( 2, 9 );
		$b       = wp_rand( 1, 9 );
		$answer  = $a + $b;
		$expires = time() + self::TOKEN_TTL;
		$sig     = self::sign_challenge( $answer, $expires );
		?>
		<div class="rls-hp-wrap" aria-hidden="true">
			<label for="rls_company_url">Website</label>
			<input type="text" name="rls_company_url" id="rls_company_url" value="" tabindex="-1" autocomplete="off">
		</div>
		<div class="rls-challenge-box">
			<label for="rls_math_answer">
				<?php
				echo esc_html(
					sprintf(
						'تایید امنیتی (ضد ربات): حاصل %d + %d چند می‌شود؟',
						$a,
						$b
					)
				);
				?>
			</label>
			<input type="text" inputmode="numeric" name="rls_math_answer" id="rls_math_answer" value="" required autocomplete="off" placeholder="مثلاً 12 یا ۱۲">
			<input type="hidden" name="rls_math_exp" value="<?php echo esc_attr( (string) $expires ); ?>">
			<input type="hidden" name="rls_math_sig" value="<?php echo esc_attr( $sig ); ?>">
		</div>
		<?php
	}

	/**
	 * Verify rate limit, honeypot, and math challenge on interactive wp-login.php POST requests.
	 *
	 * @param WP_User|WP_Error|null $user     Existing authentication result.
	 * @param string                $username Submitted username.
	 * @param string                $password Submitted password.
	 * @return WP_User|WP_Error|null
	 */
	public static function verify_login_request( $user, $username, $password ) {
		// Only enforce on actual interactive login POSTs (skip empty/REST/CLI/Application Password auth).
		if ( empty( $username ) && empty( $password ) ) {
			return $user;
		}
		if ( ( defined( 'REST_REQUEST' ) && REST_REQUEST ) || ( defined( 'WP_CLI' ) && WP_CLI ) ) {
			return $user;
		}

		$is_wp_login = isset( $_SERVER['REQUEST_METHOD'] )
			&& 'POST' === strtoupper( sanitize_text_field( wp_unslash( $_SERVER['REQUEST_METHOD'] ) ) )
			&& isset( $_POST['log'] ); // phpcs:ignore WordPress.Security.NonceVerification.Missing -- WordPress core wp-login.php form.

		if ( ! $is_wp_login ) {
			return $user;
		}

		// 1. Check IP lockout.
		$attempts = (int) get_transient( self::get_rate_key() );
		if ( $attempts >= self::MAX_ATTEMPTS ) {
			return new WP_Error(
				'rls_rate_limited',
				'تعداد تلاش‌های ناموفق ورود بیش از حد مجاز است. لطفاً ۱۵ دقیقه دیگر دوباره تلاش کنید.'
			);
		}

		// 2. Honeypot check.
		// phpcs:ignore WordPress.Security.NonceVerification.Missing -- Login form verification before WP auth.
		$honeypot = isset( $_POST['rls_company_url'] ) ? trim( (string) wp_unslash( $_POST['rls_company_url'] ) ) : '';
		if ( '' !== $honeypot ) {
			return new WP_Error(
				'rls_bot_detected',
				'درخواست ورود نامعتبر تشخیص داده شد.'
			);
		}

		// 3. Signed Math CAPTCHA check.
		// phpcs:ignore WordPress.Security.NonceVerification.Missing -- Signed HMAC token verification on wp-login.php.
		$raw_answer = isset( $_POST['rls_math_answer'] ) ? sanitize_text_field( wp_unslash( $_POST['rls_math_answer'] ) ) : '';
		// phpcs:ignore WordPress.Security.NonceVerification.Missing
		$exp        = isset( $_POST['rls_math_exp'] ) ? absint( wp_unslash( $_POST['rls_math_exp'] ) ) : 0;
		// phpcs:ignore WordPress.Security.NonceVerification.Missing
		$sig        = isset( $_POST['rls_math_sig'] ) ? sanitize_text_field( wp_unslash( $_POST['rls_math_sig'] ) ) : '';

		$ascii_answer = trim( self::to_ascii_digits( $raw_answer ) );

		if ( '' === $ascii_answer || ! ctype_digit( $ascii_answer ) || $exp < time() || '' === $sig ) {
			return new WP_Error(
				'rls_captcha_invalid',
				'پاسخ سوال امنیتی نامعتبر یا منقضی شده است. لطفاً دوباره تلاش کنید.'
			);
		}

		$expected_sig = self::sign_challenge( (int) $ascii_answer, $exp );
		if ( ! hash_equals( $expected_sig, $sig ) ) {
			return new WP_Error(
				'rls_captcha_wrong',
				'پاسخ سوال امنیتی اشتباه است. لطفاً عدد صحیح را وارد کنید.'
			);
		}

		return $user;
	}

	/**
	 * Increment failed attempt counter for IP.
	 */
	public static function record_failed_attempt() {
		$key      = self::get_rate_key();
		$attempts = (int) get_transient( $key );
		set_transient( $key, $attempts + 1, self::LOCKOUT_WINDOW );
	}

	/**
	 * Clear failed attempt counter after a successful login.
	 */
	public static function clear_failed_attempts() {
		delete_transient( self::get_rate_key() );
	}
}

add_action( 'plugins_loaded', array( 'Rezume_Login_Shield', 'init' ) );
