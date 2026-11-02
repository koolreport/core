<?php
/**
 * This file contains process to define JSON column
 *
 * @category  Core
 * @package   KoolReport
 * @author    KoolPHP Inc <support@koolphp.net>
 * @copyright 2017-2028 KoolPHP Inc
 * @license   MIT License https://www.koolreport.com/license#mit-license
 * @link      https://www.koolphp.net
 */

/* Usage
 * ->pipe(new JsonColumn(array(
 *      "column1","column2"
 * )))
 *
 * It will turn the column1 and column2 which contains json string into array type
 */
namespace koolreport\processes;

use \koolreport\core\Process;
use \koolreport\core\Utility as Util;

/**
 * This file contains process to define JSON column
 *
 * @category  Core
 * @package   KoolReport
 * @author    KoolPHP Inc <support@koolphp.net>
 * @copyright 2017-2028 KoolPHP Inc
 * @license   MIT License https://www.koolreport.com/license#mit-license
 * @link      https://www.koolphp.net
 */
class RowNumColumn extends Process
{
    protected $order = 0;
    // Column => first row number, for columns given as "rank" => 1 or "rank" => array("start" => 1).
    protected $starts = array();
    protected $rowIndex = 0;

    public function __construct($params = null, $firstRowNumber = 0)
    {
        parent::__construct($params);
        $this->order = $firstRowNumber;
    }

    protected function onInit()
    {
        if (is_string($this->params)) {
            $this->params = [ $this->params ];
        }
        // Besides a list of column names, accept column => first number, the shape
        // assistants (and people) commonly write: array("rank" => 1) or
        // array("rank" => array("start" => 1)). It used to fail with "Cannot access offset".
        $columns = array();
        foreach ((array)$this->params as $key => $value) {
            if (is_int($key)) {
                $columns[] = $value;
                continue;
            }
            $start = is_array($value) ? Util::get($value, "start") : $value;
            if (!is_numeric($start)) {
                throw new \InvalidArgumentException(
                    "RowNumColumn: use new RowNumColumn(\"$key\", 1), or array(\"$key\" => 1) to start at 1."
                );
            }
            $columns[] = $key;
            $this->starts[$key] = $start + 0;
        }
        $this->params = $columns;
    }

    protected function onMetaReceived($metaData)
    {
        Util::init($metaData, "columns", []);
        foreach ($this->params as $rowNumCol) {
            $metaData["columns"][$rowNumCol]["type"] = "number";
        }
        return $metaData;
    }

    /**
     * Handle on data input
     *
     * @param array $data The input data row
     *
     * @return null
     */
    protected function onInput($row)
    {
        if ($row === null) $row = [];
        foreach ($this->params as $rowNumCol) {
            $row[$rowNumCol] = isset($this->starts[$rowNumCol])
                ? $this->starts[$rowNumCol] + $this->rowIndex
                : $this->order;
        }
        $this->order++;
        $this->rowIndex++;
        $this->next($row);
    }
}
