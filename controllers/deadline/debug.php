<?php

namespace Yaps\Controllers\deadlineNamespace;

class debugController extends \Yaps\YapsController{
	function defaultAct(){

}

function backupxmlRawAct(){

//echo 'xxx';
echo ($this->yaps->Deadline->backupxml());
//exit;

	}


}
