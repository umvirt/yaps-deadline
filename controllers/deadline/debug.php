<?php

namespace Yaps\Controllers\deadlineNamespace;

class debugController extends \Yaps\YapsController
{
    public function defaultAct() {}

    public function backupxmlRawAct()
    {

        //echo 'xxx';
        echo($this->yaps->Deadline->backupxml());
        //exit;

    }


}
