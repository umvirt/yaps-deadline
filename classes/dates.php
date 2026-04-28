<?php

/**
 * @package Deadline
 */

namespace Deadline;

/**
 * Record in dates table
 */
class Date
{
    /**
     *  @var int $id row id
     */
    public $id;
    /**
     * @var int $user assigned user uid
     */
    public $user;
    /**
     * @var string $date date value
     */
    public $date;
    /**
     * @var string $name deadline name
    */
    public $name;
    /**
     * @var string $description deadline description text
     */
    public $description;
}
/**
 * Dates table interface
 */
class Dates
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
        $this->items_sql = "select id, owner, date, name, description from deadline_dates";
        $this->datecount_sql = "select date, count(id) count from deadline_dates";
    }
    /**
     * Add record
     *
     * @param \Deadline\Date $obj object to add
     * @return int row id
     */
    public function add($obj)
    {
        // prepare sql
        $sql[] = "insert into deadline_dates (owner, date,name,description) values ($obj->owner,\"$obj->date\",\"$obj->name\",\"$obj->description\")";
        $sql[] = "select @@identity";
        // execute sql
        $this->db->execute($sql);
        // process a dataset
        foreach ($this->db->dataset as $v) {
            return $v['@@identity'];
        }
    }
    /**
     * Delete a row
     *
     * @return bool $ids deletion status
     */
    public function delete($ids)
    {
        // prepare sql
        $ids_ = join($ids, ",");
        $sql[] = "delete from deadline_dates where id in ($ids_)";
        $sql[] = "select from deadline_dates where id in ($ids_)";
        // execute sql
        $this->db->execute($sql);
        //check deletion
        return (count($this->db->dataset) == 0);
    }
    /**
     * Mapper function
     *
     * Convert dataset to objects list
     *
     * @param array $dataset dataset
     * @return array<\Deadline\Date> dates objects list
     */
    public function mapper($dataset)
    {
        // init list
        $x = [];
        // process dataset
        foreach ($dataset as $v) {
            // create object
            $obj = new \Deadline\Date();
            $obj->id = $v['id'];
            $obj->owner = $v['owner'];
            $obj->date = $v['date'];
            $obj->name = $v['name'];
            $obj->description = $v['description'];
            // add to list
            $x[] = $obj;
        }
        // return list
        return $x;
    }
    /**
     * Get all rows
     *
     * @return array<\Deadline\Date> dates objects list
     */
    public function items()
    {
        // prepare sql
        $sql = $this->items_sql;
        // execute sql
        $this->db->execute($sql);
        // return objects list
        return $this->mapper($this->db->dataset);
    }
    /**
     * Get only rows with actual data
     *
     * Get rows with current date and future dates
     *
     * @return array<\Deadline\Date> dates objects list
     */
    public function actualitems()
    {
        // prepare sql
        $sql = $this->items_sql . " where date>=current_date() order by date";
        // execute sql
        $this->db->execute($sql);
        // return objects list
        return $this->mapper($this->db->dataset);
    }
    /**
     * Get rows with specific id
     *
     * @param int $id row id
     * @return array<\Deadline\Date> dates objects list
     */
    public function item($id)
    {
        // prepare sql
        $sql = $this->items_sql . " where id=$id";
        // execute sql
        $this->db->execute($sql);
        // return objects list
        return $this->mapper($this->db->dataset);
    }
    /**
     * Get deadlines count by date
     *
     * @return dataset array
     */
    public function dates()
    {
        // prepare sql
        $sql = $this->datecount_sql . " group by date";
        // execute sql
        $this->db->execute($sql);
        // return array
        return $this->db->dataset;
    }
    /**
     * Save changes in object
     *
     * @param \Deadline\Date $obj object to save
     * @return bool saving status
     */
    public function save($obj)
    {
        // prepare sql
        $sql = "update deadline_dates set date=\"$obj->date\", name=\"$obj->name\", description=\"$obj->description\" where id=$obj->id";
        // execute sql
        $this->db->execute($sql);
        // return result
        return true;
    }
}
