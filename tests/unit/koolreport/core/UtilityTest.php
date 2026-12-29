<?php
namespace koolreport\core;

class UtilityTest extends \Codeception\Test\Unit
{
    /**
     * @var \UnitTester
     */
    protected $tester;
    

    // tests
    public function testStrReplaceFirst()
    {
        $str = "hello hello world!";
        $this->assertEquals(Utility::strReplaceFirst("hello","hi",$str),"hi hello world!");
    }

    public function testFormat()
    {
        $this->assertEquals(
            Utility::format(
                1234.12,
                array(
                    "type"=>"number",
                    "decPoint"=>",",
                    "thousandSep"=>".",
                    "decimals"=>1
                )
            ),
            "1.234,1"
        );

        $this->assertEquals(
            Utility::format(
                1234.12,
                array(
                    "type"=>"number",
                    "dec_point"=>",",
                    "thousand_sep"=>".",
                    "decimals"=>1
                )
            ),
            "1.234,1"
        );

        $this->assertEquals(
            Utility::format(
                1234.12,
                array(
                    "type"=>"number",
                    "decimalPoint"=>",",
                    "thousandSeparator"=>".",
                    "decimals"=>1
                )
            ),
            "1.234,1"
        );

        $this->assertEquals(
            Utility::format(
                1234.12,
                array(
                    "type"=>"number",
                    "decimalPoint"=>",",
                    "thousandSeparator"=>".",
                    "decimals"=>2,
                    "prefix"=>"$",
                    "suffix"=>"USD"
                )
            ),
            "$1.234,12USD"
        );

    }

    // A month without a day is its first day, whatever day it is today (PHP takes today's: February on a 31st is March)
    public function testParseDateMonthWithoutDay()
    {
        foreach (array(
            array("Y-m", "2021-02", "2021-02-01"),
            array("M Y", "Jun 2021", "2021-06-01"),
            array("\\d m/Y", "d 04/2021", "2021-04-01"),
            array("Y-m-d", "2021-02-28", "2021-02-28"),
            array("Y-m-d H:i:s", "2021-02-28 10:00:00", "2021-02-28"),
        ) as $case) {
            $this->assertEquals($case[2], Utility::parseDate($case[0], $case[1])->format("Y-m-d"));
        }
        $this->assertFalse(Utility::parseDate("Y-m", "no month"));
        $this->assertEquals("Feb 2021", Utility::format("2021-02", array("type" => "date", "format" => "Y-m", "displayFormat" => "M Y")));
    }
}
