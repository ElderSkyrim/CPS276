<?php
/**
 * Validation.php — reusable format checks (regex)
 *
 * Controllers call checkFormat(). JavaScript does not re-implement these patterns.
 * PHP is the final validation layer because browser checks can be skipped.
 *
 * Types used in this project:
 * name, address, city, zip, phone, email, password, none
 */
class Validation {

    private $errors = [];

    /**
     * @param string $value
     * @param string $type
     * @param string|null $customErrorMsg
     * @return bool
     */
    public function checkFormat($value, $type, $customErrorMsg = null) {

        $patterns = [

            // Letters, spaces, apostrophes, hyphens
            'name' => '/^[a-z\'\s-]{1,50}$/i',

            // Must start with a number, followed by letters, numbers and spaces
            'address' => '/^[0-9]+[A-Za-z0-9\s]+$/',

            // Letters and spaces only
            'city' => '/^[A-Za-z\s]+$/',

            // 999.999.9999
            'phone' => '/^\d{3}\.\d{3}\.\d{4}$/',

            // 12345 or 12345-6789
            'zip' => '/^\d{5}(-\d{4})?$/',

            // Standard email format
            'email' => '/^[a-zA-Z0-9._%+-]+@[a-zA-Z0-9.-]+\.[a-zA-Z]{2,}$/',

            // Minimum 8 chars, one uppercase, one number, one symbol
            'password' => '/^(?=.*[A-Z])(?=.*\d)(?=.*[^A-Za-z0-9]).{8,}$/',

            // Match anything
            'none' => '/.*/'
        ];

        // Unknown type falls back to match-all
        $pattern = $patterns[$type] ?? '/.*/';

        if (!preg_match($pattern, $value)) {

            $errorMessage =
                $customErrorMsg ??
                "Invalid $type format.";

            $this->errors[$type] =
                $errorMessage;

            return false;
        }

        return true;
    }

    /**
     * Return all accumulated errors
     */
    public function getErrors() {
        return $this->errors;
    }

    /**
     * Check if any errors exist
     */
    public function hasErrors() {
        return !empty($this->errors);
    }
}
?>