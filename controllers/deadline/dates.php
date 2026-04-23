<?php

namespace Yaps\Controllers\deadlineNamespace;

class datesController extends \Yaps\YapsController
{
    public function defaultAct()
    {


        $s = "<tr><th>&nbsp</th><th>ID</th><th>Owner</th><th>Date</th><th>Name</th><th>Description</th></tr>";

        foreach ($this->yaps->Deadline->dates->items() as $v) {
            $s .= "<tr><td><input name=ids[] value=\"$v->id\" type=checkbox></td><td><a href=" . $this->yaps->config['site_path'] . "/deadline/dates/$v->id>$v->id</a></td><td>$v->owner</td><td>$v->date</td><td>$v->name</td><td>$v->description</td></tr>";
        }

        echo "<form action=" . $this->yaps->config['site_path'] . ">";

        echo "<table border=1>$s</table>";

        echo "<p>";

        echo "<input type=submit value=\"Delete\">\n";
        echo "<input type=hidden name=ns value=deadline>\n";
        echo "<input type=hidden name=controller value=dates>\n";
        echo "<input type=hidden name=action value=delete>\n";



        echo "</form>";


    }

    public function addfrmAct()
    {

        $f = new Formgen_Form();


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


    public function addCmdAct()
    {

        $obj = new DeadlineDate();
        $obj->owner = $_SESSION['uid'];
        $obj->date = $_REQUEST['date'];
        $obj->name = $_REQUEST['name'];
        $obj->description = $_REQUEST['description'];

        return $this->yaps->Deadline->dates->add($obj);
    }


    public function deleteCmdAct()
    {

        $this->yaps->Deadline->dates->delete($_REQUEST['ids']);

    }


    public function editfrmAct()
    {

        $objs = $this->yaps->Deadline->dates->item(@$_REQUEST['id']);

        //var_dump($obj);
        //exit;
        foreach ($objs as $obj) {

            $f = new Formgen_Form();


            $f->AddField('Date', 'date', $obj->date, '', 'Deadline date');
            $f->AddField('Name', 'name', $obj->name, '', 'Deadline name');
            $f->AddField('Description', 'description', $obj->description, 'textarea', 'Dealine description');

            $f->AddHiddenField('id', $obj->id);

            $f->AddHiddenField('ns', 'deadline');
            $f->AddHiddenField('controller', 'dates');
            $f->AddHiddenField('action', 'save');
            $f->action = $this->yaps->config['site_path'];
            $f->submitlabel = "Save date";

            echo $f->render();


        }


    }


    public function saveCmdAct()
    {

        $objs = $this->yaps->Deadline->dates->item(@$_REQUEST['id']);

        foreach ($objs as $obj) {


            //$obj=new DeadlineDate();
            //$obj->owner=$_SESSION['uid'];
            $obj->date = $_REQUEST['date'];
            $obj->name = $_REQUEST['name'];
            $obj->description = $_REQUEST['description'];

            return $this->yaps->Deadline->dates->save($obj);
            //exit;
        }

    }


}
