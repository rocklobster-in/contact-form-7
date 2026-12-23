<?php
/**
 * Schema-Woven Validation API
 */

if ( ! defined( 'ABSPATH' ) ) exit; // Exit if accessed directly

use RockLobsterInc\Swv\{
	AbstractRule,
	CompositeRule,
	InvalidityException as Invalidity,
	Vocabulary,
};

use RockLobsterInc\FormDataTree\{
	FormDataTreeInterface as FormDataTree,
};

/**
 * Returns an associative array of SWV rules.
 */
function wpcf7_swv_available_rules() {
	return apply_filters( 'wpcf7_swv_available_rules', Vocabulary::RULES );
}


/**
 * Creates an SWV rule object.
 *
 * @param string $rule_name Rule name.
 * @param string|array $properties Optional. Rule properties.
 * @return AbstractRule|null The rule object, or null if it failed.
 */
function wpcf7_swv_create_rule( $rule_name, $properties = '' ) {
	$properties = wp_parse_args( $properties );

	$rules = wpcf7_swv_available_rules();

	if ( isset( $rules[$rule_name] ) and class_exists( $rules[$rule_name] ) ) {
		return new $rules[$rule_name]( $properties );
	}
}


/**
 * Returns an associative array of JSON Schema for Contact Form 7 SWV.
 */
function wpcf7_swv_get_meta_schema() {
	return array(
		'$id' => Vocabulary::IDENTIFIER,
		'$schema' => 'https://json-schema.org/draft/2020-12/schema',
		'title' => sprintf( 'SWV Core %s', Vocabulary::VERSION ),
		'type' => 'object',
		'properties' => array(
			'version' => array(
				'type' => 'string',
			),
			'locale' => array(
				'type' => 'string',
			),
			'rules' => array(
				'$dynamicRef' => '#rules',
			),
		),
		'$defs' => array(
			'rules' => array(
				'$dynamicAnchor' => 'rules',
				'type' => 'array',
				'items' => array(
					'type' => 'object',
					'required' => array( 'rule' ),
					'properties' => array(
						'rule' => array(
							'type' => 'string',
							'enum' => array_keys( wpcf7_swv_available_rules() ),
						),
						'rules' => array(
							'$dynamicRef' => '#rules',
						),
						'field' => array(
							'type' => 'string',
							'pattern' => '^[A-Za-z][-A-Za-z0-9_:]*$',
						),
						'error' => array(
							'type' => 'string',
						),
						'accept' => array(
							'type' => 'array',
							'items' => array(
								'type' => array( 'number', 'string' ),
							),
						),
						'base' => array(
							'type' => array( 'number', 'string' ),
						),
						'interval' => array(
							'type' => 'number',
							'minimum' => 0,
						),
						'threshold' => array(
							'type' => array( 'number', 'string' ),
						),
					),
				),
			),
		),
	);
}


/**
 * The schema class as a composite rule.
 */
final class WPCF7_SWV_Schema extends CompositeRule {

	/**
	 * The human-readable version of the schema.
	 */
	const version = Vocabulary::VERSION;


	/**
	 * Rule properties.
	 */
	public readonly string $locale;


	/**
	 * Constructor.
	 *
	 * @param array $properties Rule properties.
	 */
	public function __construct( array $properties = [] ) {
		$this->locale = $properties[ 'locale' ] ?? '';
	}


	/**
 	 * Validates the form data according to the logic defined by this rule.
 	 *
 	 * @param FormDataTree $form_data Form data.
 	 * @param array $context Optional context.
 	 */
	public function validate( FormDataTree $form_data, array $context = [] ) {
		foreach ( $this->rules() as $rule ) {
			if ( $rule->matches( $context ) ) {
				try {
					$rule->validate( $form_data, $context );
				} catch ( Invalidity $error ) {
					yield new WP_Error( 'swv', $error->getMessage(), $error );
				}
			}
		}

		return true;
	}


	/**
	 * Returns an array that represents the rule properties.
	 *
	 * @return array Array of rule properties.
	 */
	public function toArray(): array {
		$rules_arrays = array_map( static function ( $item ) {
			return $item->toArray();
		}, $this->rules() );

		return array(
			'$schema' => Vocabulary::IDENTIFIER,
			'version' => sprintf( 'SWV Core %s', Vocabulary::VERSION ),
			'locale' => $this->locale,
			'rules' => $rules_arrays,
		);
	}


	/**
 	 * Wrapper function for addRule.
 	 *
     * @deprecated 6.2 Use addRule()
	 *
	 * @param AbstractRule $rule Sub-rule to be added.
 	 */
	public function add_rule( AbstractRule $rule ) {
		wpcf7_deprecated_function( __METHOD__, '6.2',
			'WPCF7_SWV_Schema::addRule'
		);

		return $this->addRule( $rule );
	}


	/**
	 * Wrapper function for toArray.
     *
     * @deprecated 6.2 Use toArray()
	 *
	 * @return array Array of rule properties.
	 */
	public function to_array() {
		wpcf7_deprecated_function( __METHOD__, '6.2',
			'WPCF7_SWV_Schema::toArray'
		);

		return $this->toArray();
	}

}
