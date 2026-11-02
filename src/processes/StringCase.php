<?php
/**
 * This file contains process to handle uppercase,lowercase for string column.
 *
 * @category  Core
 * @package   KoolReport
 * @author    KoolPHP Inc <support@koolphp.net>
 * @copyright 2017-2028 KoolPHP Inc
 * @license   MIT License https://www.koolreport.com/license#mit-license
 * @link      https://www.koolphp.net
 */

/* Usage
 * ->pipe(new StringCase(array(
 *         "upper"=>"name,address",
 *         "lower"=>"name,address",
 *         "first-cap"=>"name,address",
 *         "all-cap"=>"name,address",
 *  * )))
 * first-cap: Make the first character capitalize
 * all-cap: Make all the first character of each word capitalize
 */
namespace koolreport\processes;

use \koolreport\core\Process;

/**
 * This file contains process to handle uppercase,lowercase for string column.
 *
 * @category  Core
 * @package   KoolReport
 * @author    KoolPHP Inc <support@koolphp.net>
 * @copyright 2017-2028 KoolPHP Inc
 * @license   MIT License https://www.koolreport.com/license#mit-license
 * @link      https://www.koolphp.net
 */
class StringCase extends Process
{
    /**
     * Handle on initiation
     *
     * @return null
     */
    protected function onInit()
    {
        // Accepted: "upper" => "a, b", "upper" => array("a", "b"), and the reverse shape
        // "a" => "upper" (column => case), which used to crash in explode().
        $cases = array("upper", "lower", "first-cap", "all-cap");
        $params = array();
        foreach ($this->params as $key => $value) {
            if (in_array($key, $cases, true)) {
                $columnList = is_array($value) ? $value : explode(",", $value);
            } elseif (is_string($value) && in_array($value, $cases, true)) {
                $columnList = array($key);
                $key = $value;
            } else {
                throw new \InvalidArgumentException(
                    "StringCase: use one of " . implode(", ", $cases)
                    . " as keys, e.g. array(\"upper\" => \"productName\")."
                );
            }
            foreach ($columnList as $v) {
                $params[$key][] = trim($v);
            }
        }
        $this->params = $params;
    }

    /**
     * Handle on data input
     *
     * @param array $data The input data row
     *
     * @return null
     */
    protected function onInput($data)
    {
        //Process data here
        foreach ($this->params as $func => $columns) {
            switch ($func) {
            case "upper":
                foreach ($columns as $col) {
                    $data[$col] = strtoupper($data[$col]);
                }
                break;
            case "lower":
                foreach ($columns as $col) {
                    $data[$col] = strtolower($data[$col]);
                }
                break;
            case "first-cap":
                foreach ($columns as $col) {
                    $data[$col] = ucfirst($data[$col]);
                }
                break;
            case "all-cap":
                foreach ($columns as $col) {
                    $data[$col] = ucwords($data[$col]);
                }
                break;
            }
        }
        $this->next($data);
    }
}
