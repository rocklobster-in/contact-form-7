<?php

namespace RockLobsterInc\Swv\Rules;

use RockLobsterInc\FormDataTree\{FormDataTreeInterface as FormDataTree};
use RockLobsterInc\Swv\{CompositeRule, InvalidityException as Invalidity};

final class AnyRule extends CompositeRule
{
    const RULE_NAME = "any";

    const DESCRIPTION = "An `any` rule verifies that at least one child rule in the `rules` property that matches the current context passes validation. Child rules are evaluated in order from the top; if any rule passes, the iteration terminates at that point.";

    /**
     * Rule properties.
     */
    public readonly ?string $field;
    public readonly ?string $error;

    /**
     * Constructor.
     *
     * @param array $properties Rule properties.
     */
    public function __construct(array $properties = [])
    {
        $this->field = $properties["field"] ?? null;
        $this->error = $properties["error"] ?? null;
    }

    /**
     * Returns true if this rule matches the given context.
     *
     * @param array $context Context.
     */
    public function matches(array $context): bool
    {
        if (false === parent::matches($context)) {
            return false;
        }

        return true;
    }

    /**
     * Validates the form data according to the logic defined by this rule.
     *
     * @param FormDataTree $form_data Form data.
     * @param array $context Optional context.
     */
    public function validate(FormDataTree $form_data, array $context = [])
    {
        $is_valid = null;

        foreach ($this->rules() as $rule) {
            if ($rule->matches($context)) {
                try {
                    $is_valid = true;
                    $rule->validate($form_data, $context);
                } catch (Invalidity $error) {
                    $is_valid = false;
                }

                if ($is_valid) {
                    break;
                }
            }
        }

        if (false === $is_valid) {
            throw new Invalidity($this);
        }

        return true;
    }

    /**
     * Returns an array that represents the rule properties.
     *
     * @return array Array of rule properties.
     */
    public function toArray(): array
    {
        $rules = [];

        foreach ($this->rules() as $rule) {
            $rules[] = $rule->toArray();
        }

        $output = [
            "rule" => self::RULE_NAME,
            "field" => $this->field,
            "error" => $this->error,
            "rules" => $rules,
        ];

        return array_filter($output, fn($value) => isset($value));
    }
}
