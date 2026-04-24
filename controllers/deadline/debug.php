<?php

/**
 * @package Deadline
 */

namespace Yaps\Controllers\deadlineNamespace;

/**
 * Degug controller
 */
class debugController extends \Yaps\YapsController
{
    /**
     * default action
     */
    public function defaultAct() {}
    /**
     * backupxml debug action
     */
    public function backupxmlRawAct()
    {
        echo($this->yaps->Deadline->backupxml());
    }
}
