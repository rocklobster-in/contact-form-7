<?php

namespace RockLobsterInc\Swv\Rules;

use RockLobsterInc\FormDataTree\{FormDataTreeInterface as FormDataTree};
use RockLobsterInc\Swv\{AbstractRule, InvalidityException as Invalidity};
use function RockLobsterInc\Functions\{array_flatten};
use function RockLobsterInc\Swv\{count_code_units};

final class MinLengthRule extends AbstractRule
{
    const RULE_NAME = "minlength";

    const DESCRIPTION = "A `minlength` rule counts the characters (as UTF-16 code units) in the fields specified by the `field` property. It verifies that the total number of characters is zero or a number not smaller than the number specified by the `threshold` property.";

    /**
     * Rule properties.
     */
    public readonly string $field;
    public readonly string $error;
    public readonly string $threshold;

    /**
     * Constructor.
     *
     * @param array $properties Rule properties.
     */
    public function __construct(array $properties = [])
    {
        $this->field = $properties["field"] ?? "";
        $this->error = $properties["error"] ?? "";
        $this->threshold = $properties["threshold"] ?? "";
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

        if (empty($context["text"])) {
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
        $values = $form_data->getAll($this->field);
        $values = array_flatten($values);

        if (empty($values) or !is_numeric($this->threshold)) {
            return true;
        }

        $total = 0;

        foreach ($values as $value) {
            $length = count_code_units($value);

            if (false === $length) {
                // mbstring is not loaded.
                return true;
            }

            $total += $length;
        }

        if ($total < (int) $this->threshold) {
            throw new Invalidity($this, ["cause" => $total]);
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
        return [
            "rule" => self::RULE_NAME,
            "field" => $this->field,
            "error" => $this->error,
            "threshold" => $this->threshold,
        ];
    }
}
