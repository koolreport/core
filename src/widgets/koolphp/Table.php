<?php
/**
 * This file contains Table widget
 *
 * @category  Core
 * @package   KoolReport
 * @author    KoolPHP Inc <support@koolphp.net>
 * @copyright 2017-2028 KoolPHP Inc
 * @license   MIT License https://www.koolreport.com/license#mit-license
 * @link      https://www.koolphp.net
 */

// "columns"=>array(
//     "type",
//     "{others}"=>array(
//         "type"=>"number",
//         ""=>"" //Expression or function
//     )
// )

namespace koolreport\widgets\koolphp;

use \koolreport\core\DataStore;
use \koolreport\core\Utility;
use \koolreport\core\ExpressionTemplate;
use \koolreport\core\Widget;

/**
 * This file contains Table widget

 * generated-shape-start emit-shapes.php
 * | option | type | default | description |
 * |---|---|---|---|
 * | `clientEvents` | array |  | Settings for table client events |
 * | `columns` | array<string, array{cssStyle?: mixed, decimals?: mixed, displayFormat?: mixed, escapeHtml?: bool, footer?: mixed, footerText?: mixed, format?: mixed, formatValue?: mixed, label?: mixed, prefix?: mixed, type?: mixed, width?: mixed}> | `array()` | List of columns to display and their settings |
 * | `cssClass` | array | `array()` | Set css class for table, row and cell |
 * | `data` | array |  | The table's rows as a PHP array of associative rows. Column types are guessed from the first row. Prefer `dataSource`/`dataStore` for datastore-backed tables. |
 * | `emptyValue` | mixed | `0` | Value rendered in a cell whose data key is missing or `null`. Note: it does NOT replace empty strings or `0` values, only absent/null cells. |
 * | `escapeHtml` | bool | `false` | Show cell text as text: data values that contain HTML (`<`, `&`, quotes) are escaped instead of becoming markup. Applies to cells shown by the default formatting or a string `formatValue`, to group header placeholders and to footer values; a `formatValue` function, which may return HTML on purpose, is left as it is. A column's own `escapeHtml` overrides the table's. Turn it on when the data can contain text written by users. |
 * | `excludedColumns` | array | `array()` | Column keys to hide from the table. A list of column names that are dropped from the rendered columns. |
 * | `groupCellsInColumns` | array |  | An alias of `removeDuplicate` |
 * | `grouping` | array |  | Group rows by column value. A map of column key => config, or column key => column-name string (shorthand). Config keys: `top`, `bottom`, `calculate`, `css`, `cssClass`, `sort`. |
 * | `headers` | array | `array()` | Extra header rows above the column labels. A list of rows; each row is a map of header text => attribute array (`["colSpan" => "2", "align" => "center"]`), with `label` as an optional override of the text. |
 * | `paging` | array |  | Settings for table paging: `true`, or an array with `pageSize` (10), `pageIndex` (0) and `align` (`"left"`). `false` or leaving it out shows every row. |
 * | `removeDuplicate` | array | `array()` | List of column names or orders that you want to remove duplicate |
 * | `responsive` | bool | `false` | Wrap the table in a horizontally-scrollable container. |
 * | `rowspan` | array |  | An alias of `removeDuplicate` |
 * | `showFooter` | mixed |  | Show a footer row with aggregated column values. `"top"` renders the footer above the body; any other truthy value (e.g. `true`, `"bottom"`) renders it below. When unset, the footer is shown if any column sets `footer` or `footerText`; `false` hides it. |
 * | `showHeader` | bool | `true` | Render the `<thead>` (the `headers` group rows and the column-label row). Set `false` to suppress the header entirely. |
 * | `sorting` | array | `array()` | Sort the table by column. An associative map of column name => `"asc"`/`"desc"`, or column name => comparator callable. |
 *
 * Also the options of koolreport\core\Widget: `dataSource`, `dataStore`, `jsonRender`, `language`, `name`, `onReady`, `report`, `themeBase`, `themeCssClass`, `withoutLoader`.
 * generated-shape-end emit-shapes.php
 *
 * @method static mixed create(array{
 *     clientEvents?: mixed,
 *     columns?: array<int|string, string|array{cssStyle?: mixed, decimals?: mixed, displayFormat?: mixed, escapeHtml?: mixed, footer?: mixed, footerText?: mixed, format?: mixed, formatValue?: mixed, label?: mixed, prefix?: mixed, type?: mixed, width?: mixed}>,
 *     cssClass?: array,
 *     data?: mixed,
 *     dataSource?: mixed,
 *     dataStore?: mixed,
 *     emptyValue?: mixed,
 *     escapeHtml?: mixed,
 *     excludedColumns?: array,
 *     groupCellsInColumns?: mixed,
 *     grouping?: mixed,
 *     headers?: array,
 *     jsonRender?: mixed,
 *     language?: mixed,
 *     name?: mixed,
 *     onReady?: mixed,
 *     paging?: array|bool,
 *     removeDuplicate?: mixed,
 *     report?: mixed,
 *     responsive?: mixed,
 *     rowspan?: mixed,
 *     showFooter?: mixed,
 *     showHeader?: mixed,
 *     sorting?: array|false,
 *     themeBase?: mixed,
 *     themeCssClass?: mixed,
 *     withoutLoader?: mixed,
 * } $params, bool $return = false)

 * @category  Core
 * @package   KoolReport
 * @author    KoolPHP Inc <support@koolphp.net>
 * @copyright 2017-2028 KoolPHP Inc
 * @license   MIT License https://www.koolreport.com/license#mit-license
 * @link      https://www.koolphp.net
 */
class Table extends Widget implements TableOptions
{
    protected $name;
    protected $columns;
    protected $cssClass;
    protected $removeDuplicate;
    protected $excludedColumns;
    protected $formatFunction;

    protected $showFooter;
    protected $showHeader;

    protected $paging;

    protected $clientEvents;

    protected $headers;
    protected $responsive;

    protected $group;
    protected $sorting;

    protected $emptyValue;
    protected $escapeHtml;

    /**
     * Return the resource settings for table
     * 
     * @return array The resource settings of table widget
     */
    protected function resourceSettings()
    {
        return array(
            "library" => array("jQuery"),
            "folder" => "table",
            "js" => array("table.js"),
            "css" => array("table.css"),
        );
    }

    /**
     * Handle the initation
     * 
     * @return null
     */
    protected function onInit()
    {
        $this->useLanguage();
        $this->useDataSource();
        $this->useAutoName("ktable");
        $this->emptyValue = Utility::get($this->params, "emptyValue", 0);
        $this->escapeHtml = (bool)Utility::get($this->params, "escapeHtml", false);
        $this->clientEvents = Utility::get($this->params, "clientEvents");
        $this->columns = Utility::get($this->params, "columns", array());

        if ($this->dataStore == null) {
            $data = Utility::get($this->params, "data");
            if (is_array($data)) {
                if (count($data) > 0) {
                    $this->dataStore = new DataStore;
                    $this->dataStore->data($data);
                    $row = $data[0];
                    $meta = array("columns" => array());
                    foreach ($row as $cKey => $cValue) {
                        $meta["columns"][$cKey] = array(
                            "type" => Utility::guessType($cValue),
                        );
                    }
                    $this->dataStore->meta($meta);
                } else {
                    $this->dataStore = new DataStore;
                    $this->dataStore->data(array());
                    $metaColumns = array();
                    foreach ($this->columns as $cKey => $cValue) {
                        if (gettype($cValue) == "array") {
                            $metaColumns[$cKey] = $cValue;
                        } else {
                            $metaColumns[$cValue] = array();
                        }
                    }
                    $this->dataStore->meta(array("columns" => $metaColumns));
                }
            }
            if ($this->dataStore == null) {
                throw new \Exception("dataSource is required for Table");
                return;
            }
        }

        if ($this->dataStore->countData() == 0 && count($this->dataStore->meta()["columns"]) == 0) {
            $meta = array("columns" => array());
            foreach ($this->columns as $cKey => $cValue) {
                if (gettype($cValue) == "array") {
                    $meta["columns"][$cKey] = $cValue;
                } else {
                    $meta["columns"][$cValue] = array();
                }
            }
            $this->dataStore->meta($meta);
        }

        $removeDuplicate = Utility::get($this->params, "removeDuplicate", array());
        $rowspan = Utility::get($this->params, "rowspan", $removeDuplicate);
        $groupCellsInColumns = Utility::get($this->params, "groupCellsInColumns", $rowspan);
        $this->removeDuplicate = $groupCellsInColumns;
        
        $this->cssClass = Utility::get($this->params, "cssClass", array());
        $this->excludedColumns = Utility::get($this->params, "excludedColumns", array());

        $this->showFooter = Utility::get($this->params, "showFooter");
        if ($this->showFooter === null) {
            // A column "footer"/"footerText" with showFooter left unset used to render no
            // footer at all, silently. Unset now means "show it when a column asks for one";
            // an explicit false still hides it.
            foreach (Utility::get($this->params, "columns", array()) as $cSetting) {
                if (is_array($cSetting)
                    && (isset($cSetting["footer"]) || isset($cSetting["footerText"]))
                ) {
                    $this->showFooter = true;
                    break;
                }
            }
        }
        $this->showHeader = Utility::get($this->params, "showHeader", true);

        $this->paging = Utility::get($this->params, "paging");
        // false means no paging, as when the option is left out ("paging" => false used to turn paging on)
        if ($this->paging === false) {
            $this->paging = null;
        }
        if ($this->paging !== null) {
            $this->paging = array(
                "pageSize" => Utility::get($this->paging, "pageSize", 10),
                "pageIndex" => Utility::get($this->paging, "pageIndex", 0),
                "align" => Utility::get($this->paging, "align", "left"),
            );
            $this->paging["itemCount"] = $this->dataStore->countData();
            $this->paging["pageCount"] = ceil($this->paging["itemCount"] / $this->paging["pageSize"]);
        }

        //Header Group
        $this->headers = Utility::get($this->params, "headers", array());
        $this->responsive = Utility::get($this->params, "responsive", false);
        $this->sorting = Utility::get($this->params, "sorting", array());
        // Only column => "asc"/"desc" (or a comparator) sorts; anything else (false, true) means no sorting.
        // A non-array used to crash in count() on PHP 8.
        if (!is_array($this->sorting)) {
            $this->sorting = array();
        }

        $group = Utility::get($this->params, "grouping");
        $this->group = array();
        if ($group) {
            foreach ($group as $cKey => $cValue) {
                if (gettype($cValue) == "array") {
                    $this->group[$cKey] = $cValue;
                } else if (gettype($cValue) == "string") {
                    $this->group[$cValue] = array(
                        "top" => "<strong>{" . $cValue . "}</strong>",
                    );
                }
            }
        }
    }

    /**
     * Format value
     * 
     * @param mixed $value  The value needed to be formatted
     * @param mixed $format The format settings
     * @param mixed $row    The row that value belongs to
     * 
     * @return string Formatted value
     */
    public static function formatValue($value, $format, $row = null, $cKey = null)
    {
        $formatValue = Utility::get($format, "formatValue");
        if (is_string($formatValue)) {
            // "@value" is read as a value, never pasted into the code: see ExpressionTemplate.
            $fv = ExpressionTemplate::evaluate($formatValue, array("@value" => "value"), array("value" => $value));
            return Utility::format($fv, $format);
        } else if (is_callable($formatValue)) {
            return $formatValue($value, $row, $cKey);
        } else {
            return Utility::format($value, $format);
        }
    }

    /**
     * Whether a column's text is escaped: its own "escapeHtml", else the table's
     *
     * @param array $column The column settings
     *
     * @return bool
     */
    public function escapesHtml($column)
    {
        return (bool)Utility::get($column, "escapeHtml", $this->escapeHtml);
    }

    /**
     * The HTML of a cell: its formatted value, escaped when the column escapes HTML. A
     * formatValue function is the developer's own HTML and is never escaped.
     *
     * @param mixed  $value  The cell value
     * @param array  $column The column settings
     * @param array  $row    The row
     * @param string $cKey   The column key
     *
     * @return string
     */
    public function cellHtml($value, $column, $row, $cKey)
    {
        $formatValue = Utility::get($column, "formatValue");
        // a text for "there is nothing" is shown as it is; a number column would make it 0
        $nothing = !$formatValue && is_string($this->emptyValue) && !is_numeric($this->emptyValue) && $value === $this->emptyValue;
        $html = $nothing ? $value : Table::formatValue($value, $column, $row, $cKey);
        $custom = (!is_string($formatValue) && is_callable($formatValue)) || strpos((string)$cKey, "__custom") === 0;
        if (!$custom && $this->escapesHtml($column) && is_scalar($html)) {
            $html = htmlspecialchars((string)$html, ENT_QUOTES | ENT_SUBSTITUTE, "UTF-8");
        }
        return $html;
    }

    /**
     * Group the level
     * 
     * @param array $meta           The metadata
     * @param array $groupModel     The group model
     * @param object $store          The store
     * @param array $result         The previous result
     * @param array $level          The level
     * @param array $start          The starting position
     * @param array $previousParams The previous parameters
     * 
     * @return array Result
     */
    static function groupLevel(
        $meta, 
        $groupModel, 
        $store, 
        &$result, 
        $level = 0,
        $start = 0, 
        $previousParams = array(),
        $escapeHtml = false
    ) {
        $keys = array_keys($groupModel);
        // With escapeHtml, the values put into "top"/"bottom" text templates are escaped
        $fill = function ($template, $agroup) use ($escapeHtml) {
            if ($escapeHtml) {
                foreach ($agroup as $k => $v) {
                    if (is_scalar($v)) {
                        $agroup[$k] = htmlspecialchars((string)$v, ENT_QUOTES | ENT_SUBSTITUTE, "UTF-8");
                    }
                }
            }
            return Utility::strReplace($template, $agroup);
        };
        $store->breakGroup(
            $keys[$level],
            function ($store, $localStart) use ($meta, $groupModel, &$result, $keys, $level, $start, $previousParams, $fill, $escapeHtml) {
                $by = $keys[$level];
                $agroup = array_merge(
                    $previousParams,
                    array(
                        "{" . $by . "}" => $store->get(0, $by),
                        "{count}" => $store->count(),
                    )
                );
                $previousParams["{" . $by . "}"] = $agroup["{" . $by . "}"];
                $calculate = Utility::get($groupModel[$by], "calculate", array());
                $css = Utility::get($groupModel[$by], "css");
                $cssClass = Utility::get($groupModel[$by], "cssClass");
                foreach ($calculate as $paramName => $def) {
                    if (is_array($def)) {
                        $method = strtolower($def[0]);
                        if (in_array($method, array("sum", "count", "min", "max", "mode","avg"))) {
                            $agroup[$paramName] = Table::formatValue($store->$method($def[1]), $meta["columns"][$def[1]]);
                        }

                    } else if (is_callable($def)) {
                        $agroup[$paramName] = $def($store);
                    }
                }
                $startTemplate = Utility::get($groupModel[$by], "top");
                $endTemplate = Utility::get($groupModel[$by], "bottom");

                if ($startTemplate) {
                    if (!isset($result[$start + $localStart])) {
                        $result[$start + $localStart] = array();
                    }
                    $item = array(
                        $start + $localStart,
                        $start + $localStart + $agroup["{count}"],
                        is_string($startTemplate) ? $fill($startTemplate, $agroup) :
                        (is_callable($startTemplate) ? $startTemplate($agroup) : $startTemplate),
                        null, null,
                    );
                    if ($css) {
                        $item[3] = gettype($css) == "string" ? $css : $css($agroup);
                    }
                    if ($cssClass) {
                        $item[4] = gettype($cssClass) == "string" ? $cssClass : $cssClass($agroup);
                    }
                    array_push($result[$start + $localStart], $item);
                }
                if ($endTemplate) {
                    if (!isset($result[$start + $localStart + $agroup["{count}"]])) {
                        $result[$start + $localStart + $agroup["{count}"]] = array();
                    }

                    $item = array(
                        $start + $localStart,
                        $start + $localStart + $agroup["{count}"],
                        is_string($endTemplate) ? $fill($endTemplate, $agroup) :
                        (is_callable($endTemplate) ? $endTemplate($agroup) : $endTemplate),
                        null, null,
                    );
                    if ($css) {
                        $item[3] = gettype($css) == "string" ? $css : $css($agroup);
                    }
                    if ($cssClass) {
                        $item[4] = gettype($cssClass) == "string" ? $cssClass : $cssClass($agroup);
                    }
                    array_unshift($result[$start + $localStart + $agroup["{count}"]], $item);
                }
                if ($level < count($keys) - 1) {
                    Table::groupLevel($meta, $groupModel, $store, $result, $level + 1, $start + $localStart, $previousParams, $escapeHtml);
                }
            }
        );
    }

    /**
     * Generate groups for table grouping
     * 
     * @param array $meta The meta data of table
     *
     * @return array List of results
     */
    protected function generateGroups($meta)
    {
        if ($this->group) {
            $result = array();
            $sorts = array();
            foreach ($this->group as $by => $settings) {
                $sorts[$by] = Utility::get($settings, "sort", "asc");
            }
            $sorts = array_merge($sorts, $this->sorting);
            $this->dataStore->sort($sorts);
            Table::groupLevel($meta, $this->group, $this->dataStore, $result, 0, 0, array(), $this->escapeHtml);
            return $result;
        }
        return false;
    }

    /**
     * Echo the row group content in html
     * 
     * @param array   $groups  The groups
     * @param integer $index   The index of data rows
     * @param integer $colspan The number of colspan
     * 
     * @return null
     */
    protected function renderRowGroup($groups, $index, $colspan)
    {
        if ($groups && isset($groups[$index])) {
            foreach ($groups[$index] as $grow) {
                if ($this->paging) {
                    $grow[3] = "display:none;" . $grow[3];
                }
                echo "<tr from='$grow[0]' to='$grow[1]' class='row-group" . ($grow[4] ? " $grow[4]" : "") . "' " . ($grow[3] ? "style='$grow[3]'" : "") . ">";
                if (strpos($grow[2], "<td") === 0) {
                    echo $grow[2];
                } else {
                    echo "<td colspan='$colspan'>$grow[2]</td>";
                }
                echo "</tr>";
            }
        }
    }

    /**
     * Handle on widget rendering
     * 
     * @return null
     */
    public function onRender()
    {

        $meta = $this->dataStore->meta();
        $showColumnKeys = array();

        if ($this->columns == array()) {
            if ($row = $this->dataStore[0]) {
                $showColumnKeys = array_keys($row);
            } else if (count($meta["columns"]) > 0) {
                $showColumnKeys = array_keys($meta["columns"]);
            }
        } else {
            foreach ($this->columns as $cKey => $cValue) {

                if ($cKey === "{others}") {
                    $allKeys = array_keys($this->dataStore[0]);
                    foreach ($allKeys as $k) {
                        if (!in_array($k, $showColumnKeys)) {
                            $meta["columns"][$k] = array_merge($meta["columns"][$k], $cValue);
                            array_push($showColumnKeys, $k);
                        }
                    }
                } else if (gettype($cKey)=="integer" && gettype($cValue) == "array") {
                    $customKey = "__custom$cKey";
                    $trueCKey = Utility::get($cValue,0);
                    array_push($showColumnKeys, $customKey);
                    $meta["columns"][$customKey] = array_merge(array(
                        "label"=>$trueCKey?$trueCKey:"Custom Column",
                        "value"=>($trueCKey)?
                            function($row) use ($trueCKey){return $row[$trueCKey];}:
                            function($row){return "";},
                        "type"=>"string",
                    ),$cValue);
                } else {
                    if (gettype($cValue) == "array") {
                        if ($cKey === "#") {
                            $meta["columns"][$cKey] = array(
                                "type" => "number",
                                "label" => "#",
                                "start" => 1,
                            );
                        }
                        if (!isset($meta["columns"][$cKey])) $meta["columns"][$cKey] = [];
                        $meta["columns"][$cKey] = array_merge($meta["columns"][$cKey], $cValue);
                        if (!in_array($cKey, $showColumnKeys)) {
                            array_push($showColumnKeys, $cKey);
                        }
                    } else {
                        if ($cValue === "#") {
                            $meta["columns"][$cValue] = array(
                                "type" => "number",
                                "label" => "#",
                                "start" => 1,
                            );
                        }
                        if (!in_array($cValue, $showColumnKeys)) {
                            array_push($showColumnKeys, $cValue);
                        }
                    }

                }
            }
        }

        $cleanColumnKeys = array();
        foreach ($showColumnKeys as $key) {
            if (!in_array($key, $this->excludedColumns)) {
                array_push($cleanColumnKeys, $key);
            }
        }
        $showColumnKeys = $cleanColumnKeys;

        if (count($this->group) === 0 && count($this->sorting)>0) {
            $this->dataStore->sort($this->sorting);
        }

        //Prepare data
        $this->template(
            "Table",
            array(
                "showColumnKeys" => $showColumnKeys,
                "meta" => $meta,
            )
        );
    }
}
