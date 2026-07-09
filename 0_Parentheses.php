<?php

class ParenthesesValidator {
    public function isValid($s) {
        $stack = [];
        $map = [
            ')' => '(',
            '}' => '{',
            ']' => '['
        ];

        for ($i = 0; $i < strlen($s); $i++) {
            $char = $s[$i];

            if (isset($map[$char])) {
                $topElement = empty($stack) ? '#' : array_pop($stack);
                if ($topElement != $map[$char]) {
                    return false;
                }
            } else {
                array_push($stack, $char);
            }
        }

        return empty($stack);
    }
}

$validator = new ParenthesesValidator();
echo "Input: ()[]{} -> Output: " . ($validator->isValid("()[]{}") ? "true" : "false") . "\n";
echo "Input: ([)] -> Output: " . ($validator->isValid("([)]") ? "true" : "false") . "\n";
?>