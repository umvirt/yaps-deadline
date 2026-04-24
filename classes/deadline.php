<?php

/**
 * @package Deadline
 */
/**
 * Deadline module class
 */
class Deadline extends \Yaps\YapsModule
{
    /**
     * Constructor
     *
     * @param DatabaseConnection $db database connection
     * @return void
     */
    public function __construct($db)
    {
        $this->db = $db;
        $this->dates = new \Deadline\Dates($db);
    }
    /**
     * Backup database in XML
     * @return void
     */
    public function backupxml()
    {
        // create XML document
        $dom = new DOMDocument('1.0', 'utf-8');
        $dom->formatOutput = true;
        // create root element
        $root = $dom->createElement('module');
        //create dates element
        $dates = $dom->createElement('dates');
        // process all dates
        foreach ($this->dates->items() as $v) {
            // create element
            $date = $dom->createElement('dates');
            $date->appendChild($dom->createElement('id', $v->id));
            $date->appendChild($dom->createElement('date', $v->date));
            $date->appendChild($dom->createElement('name', base64_encode($v->name)));
            $date->appendChild($dom->createElement('description', base64_encode($v->description)));
            // append element to dates element
            $dates->appendChild($date);
        }
        //append parent element to root element
        $root->appendChild($dates);
        //append root element to document
        $dom->appendChild($root);
        //return XML code
        return $dom->saveXML();
    }
    /**
     * Backup module data to path
     *
     * @param string $path path to backup files
     */
    public function backup($path)
    {
        // get dates backup XML code
        $result = $this->backupxml();
        // save dates backup XML code in file
        file_put_contents($path . '/deadline.xml', $result);
    }
}
