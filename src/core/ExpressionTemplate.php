<?php
/**
 * This file contains ExpressionTemplate, which turns a PHP expression with placeholders into
 * a function of the placeholder values.
 *
 * @category  Core
 * @package   KoolReport
 * @author    KoolPHP Inc <support@koolphp.net>
 * @copyright 2017-2028 KoolPHP Inc
 * @license   MIT License https://www.koolreport.com/license#mit-license
 * @link      https://www.koolphp.net
 */

namespace koolreport\core;

/**
 * String expressions such as CalculatedColumn's "{price}*{qty}" and Table's formatValue
 * "@value*2" used to be evaluated after pasting the raw values into the PHP code, so a value
 * from the data was parsed as code. Here the expression is compiled once, with each
 * placeholder turned into a variable reference according to where it appears:
 *
 * - in code:                       {price}*{qty}        => $v['price']*$v['qty']
 * - inside a single-quoted string: '{country} : $'      => (''.$v['country'].' : $')
 * - inside a double-quoted string: "Total {amount}"     => "Total {$v['amount']}"
 *
 * Values are only ever read from variables, never parsed, so the result is the same as before
 * for ordinary values while text such as quotes or code in the data stays text.
 *
 * @category  Core
 * @package   KoolReport
 * @author    KoolPHP Inc <support@koolphp.net>
 * @copyright 2017-2028 KoolPHP Inc
 * @license   MIT License https://www.koolreport.com/license#mit-license
 * @link      https://www.koolphp.net
 */
class ExpressionTemplate
{
    const MARKER = "__KOOLREPORT_PLACEHOLDER_";

    /**
     * Compiled functions, by template and placeholder set
     *
     * @var array
     */
    protected static $compiled = array();

    /**
     * Compile an expression into a function of the placeholder values
     *
     * @param string $template     A PHP expression containing placeholders
     * @param array  $placeholders Placeholder text => key in the values array,
     *                             e.g. array("{price}" => "price")
     *
     * @return \Closure function(array $values) returning the value of the expression
     */
    public static function compile($template, $placeholders)
    {
        $cacheKey = $template . "\0" . implode("\0", array_keys($placeholders))
            . "\0" . implode("\0", array_values($placeholders));
        if (!isset(static::$compiled[$cacheKey])) {
            static::$compiled[$cacheKey] = static::build($template, $placeholders);
        }
        return static::$compiled[$cacheKey];
    }

    /**
     * Evaluate an expression with the given placeholder values
     *
     * @param string $template     A PHP expression containing placeholders
     * @param array  $placeholders Placeholder text => key in $values
     * @param array  $values       Key => value
     *
     * @return mixed The value of the expression
     */
    public static function evaluate($template, $placeholders, $values)
    {
        $function = static::compile($template, $placeholders);
        return $function($values);
    }

    /**
     * Build the function for a template
     *
     * @param string $template     A PHP expression containing placeholders
     * @param array  $placeholders Placeholder text => key in the values array
     *
     * @return \Closure
     */
    protected static function build($template, $placeholders)
    {
        // Longest placeholders first, so "@values" is not consumed by "@value".
        uksort(
            $placeholders,
            function ($a, $b) {
                return strlen($b) - strlen($a);
            }
        );
        $markers = array();
        $marked = $template;
        $i = 0;
        foreach ($placeholders as $text => $key) {
            if ($text === "" || strpos($marked, $text) === false) {
                continue;
            }
            $marker = ExpressionTemplate::MARKER . ($i++) . "__";
            $marked = str_replace($text, $marker, $marked);
            $markers[$marker] = $key;
        }

        $code = "";
        $tokens = token_get_all("<?php " . $marked);
        array_shift($tokens);
        foreach ($tokens as $token) {
            $id = is_array($token) ? $token[0] : null;
            $text = is_array($token) ? $token[1] : $token;
            if (strpos($text, ExpressionTemplate::MARKER) === false
                || $id === T_COMMENT || $id === T_DOC_COMMENT
            ) {
                $code .= $text;
            } elseif ($id === T_CONSTANT_ENCAPSED_STRING && $text[0] === "'") {
                $code .= "(" . static::replaceMarkers($text, $markers, "'.%s.'") . ")";
            } elseif ($id === T_CONSTANT_ENCAPSED_STRING || $id === T_ENCAPSED_AND_WHITESPACE) {
                $code .= static::replaceMarkers($text, $markers, "{%s}");
            } else {
                $code .= static::replaceMarkers($text, $markers, "%s");
            }
        }

        return eval('return function ($__v) { return ' . $code . '; };');
    }

    /**
     * Replace the markers in a piece of code with references to the values array
     *
     * @param string $text    The code
     * @param array  $markers Marker => key in the values array
     * @param string $format  sprintf format wrapping the variable reference
     *
     * @return string
     */
    protected static function replaceMarkers($text, $markers, $format)
    {
        foreach ($markers as $marker => $key) {
            $text = str_replace(
                $marker,
                sprintf($format, '$__v[' . var_export($key, true) . ']'),
                $text
            );
        }
        return $text;
    }
}
