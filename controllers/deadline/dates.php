<?php

/**
 * @package Deadline
 */

namespace Yaps\Controllers\deadlineNamespace;

/**
 * Dates controller
 */
class datesController extends \Yaps\YapsController
{
    /**
     * default action
     */
    public function defaultAct()
    {

        // delete record form
        echo "<form action=" . $this->yaps->config['site_path'] . ">";

        // init table buffer and add header
        $s = "<tr><th>&nbsp</th><th>ID</th><th>Owner</th><th>Date</th><th>Name</th><th>Description</th></tr>";
        // process all dates
        foreach ($this->yaps->Deadline->dates->items() as $v) {
            // add row to table buffer
            $s .= "<tr><td><input name=ids[] value=\"$v->id\" type=checkbox></td><td><a href=" . $this->yaps->config['site_path'] . "/deadline/dates/$v->id>$v->id</a></td><td>$v->owner</td><td>$v->date</td><td>$v->name</td><td>$v->description</td></tr>";
        }
        // print table
        echo "<table border=1>$s</table>";

        echo "<p>";
        echo "<input type=submit value=\"Delete\">\n";
        echo "<input type=hidden name=ns value=deadline>\n";
        echo "<input type=hidden name=controller value=dates>\n";
        echo "<input type=hidden name=action value=delete>\n";
        echo "</form>";
    }
    /**
     * add date form action
     */
    public function addfrmAct()
    {

        $f = new \Yaps\Tools\Formgen\FormgenForm();
        $f->AddField('Date', 'date', '', '', 'Deadline date');
        $f->AddField('Name', 'name', '', '', 'Deadline name');
        $f->AddField('Description', 'description', '', 'textarea', 'Dealine description');
        $f->AddHiddenField('ns', 'deadline');
        $f->AddHiddenField('controller', 'dates');
        $f->AddHiddenField('action', 'add');
        $f->action = $this->yaps->config['site_path'];
        $f->submitlabel = "Add date";
        echo $f->render();
    }
    /**
     * add date command action
     */
    public function addCmdAct()
    {
        // create object
        $obj = new \Deadline\Date();
        $obj->owner = $_SESSION['uid'];
        $obj->date = $_REQUEST['date'];
        $obj->name = $_REQUEST['name'];
        $obj->description = $_REQUEST['description'];
        //add object
        return $this->yaps->Deadline->dates->add($obj);
    }
    /**
     * delete dates command action
     */
    public function deleteCmdAct()
    {
        //delete dates
        return $this->yaps->Deadline->dates->delete($_REQUEST['ids']);
    }
    /**
     * edit date form action
     */
    public function editfrmAct()
    {
        //get objects list with pecific id
        $objs = $this->yaps->Deadline->dates->item(@$_REQUEST['id']);
        //proccess list
        foreach ($objs as $obj) {
            // init formgen
            $f = new \Yaps\Tools\Formgen\FormgenForm();
            // add fields
            $f->AddField('Date', 'date', $obj->date, '', 'Deadline date');
            $f->AddField('Name', 'name', $obj->name, '', 'Deadline name');
            $f->AddField('Description', 'description', $obj->description, 'textarea', 'Dealine description');
            // add hidden fields
            $f->AddHiddenField('id', $obj->id);
            $f->AddHiddenField('ns', 'deadline');
            $f->AddHiddenField('controller', 'dates');
            $f->AddHiddenField('action', 'save');
            // set action
            $f->action = $this->yaps->config['site_path'];
            // set button label
            $f->submitlabel = "Save date";
            //render a form
            echo $f->render();
        }
    }
    /**
     * save date command action
     */
    public function saveCmdAct()
    {
        //get objects list with pecific id
        $objs = $this->yaps->Deadline->dates->item(@$_REQUEST['id']);
        //proccess list
        foreach ($objs as $obj) {
            //set new values
            $obj->date = $_REQUEST['date'];
            $obj->name = $_REQUEST['name'];
            $obj->description = $_REQUEST['description'];
            //save object
            return $this->yaps->Deadline->dates->save($obj);
        }
    }
}
