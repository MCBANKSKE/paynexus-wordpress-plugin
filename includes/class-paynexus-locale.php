<?php
/**
 * Country and provider settings: Kenya, Uganda, Tanzania.
 *
 * @package PayNexus
 */

defined( 'ABSPATH' ) || exit;

class PayNexus_Locale {

    const COUNTRIES = array(
        'KE' => array( 'name' => 'Kenya', 'dial' => '254', 'currency' => 'KES', 'example' => '0712345678', 'provider' => 'mpesa' ),
        'UG' => array( 'name' => 'Uganda', 'dial' => '256', 'currency' => 'UGX', 'example' => '0772123456', 'provider' => 'mtn' ),
        'TZ' => array( 'name' => 'Tanzania', 'dial' => '255', 'currency' => 'TZS', 'example' => '0754123456', 'provider' => 'vodacom' ),
    );

    const PROVIDERS = array(
        'mpesa'   => 'M-Pesa',
        'airtel'  => 'Airtel Money',
        'mtn'     => 'MTN MoMo',
        'vodacom' => 'M-Pesa',
    );

    /** Store country from the plugin settings (default Kenya). */
    public static function country() {
        $c = strtoupper( (string) paynexus()->get_option( 'country', 'KE' ) );
        return isset( self::COUNTRIES[ $c ] ) ? $c : 'KE';
    }

    /** Provider from the settings, or the country's main provider. */
    public static function provider() {
        $p = (string) paynexus()->get_option( 'provider', '' );
        return isset( self::PROVIDERS[ $p ] ) ? $p : self::COUNTRIES[ self::country() ]['provider'];
    }

    public static function provider_name() {
        return self::PROVIDERS[ self::provider() ];
    }

    public static function dial() {
        return self::COUNTRIES[ self::country() ]['dial'];
    }

    public static function example() {
        return self::COUNTRIES[ self::country() ]['example'];
    }

    /** Pattern for the phone input: 0XXXXXXXXX, XXXXXXXXX or <dial>XXXXXXXXX. */
    public static function pattern() {
        return '^(?:\+?' . self::dial() . '|0)?\d{9}$';
    }

    /** Normalise to international form without "+", or '' if not valid. */
    public static function normalize( $phone ) {
        $digits = preg_replace( '/\D+/', '', (string) $phone );
        $dial   = self::dial();
        if ( strlen( $digits ) === 12 && strpos( $digits, $dial ) === 0 ) {
            return $digits;
        }
        if ( strlen( $digits ) === 10 && $digits[0] === '0' ) {
            return $dial . substr( $digits, 1 );
        }
        if ( strlen( $digits ) === 9 ) {
            return $dial . $digits;
        }
        return '';
    }

    /** Extra API fields for /api/payments/initiate. */
    public static function api_fields() {
        $fields = array( 'country' => self::country() );
        if ( paynexus()->get_option( 'provider', '' ) ) {
            $fields['provider'] = self::provider();
        }
        return $fields;
    }
}
