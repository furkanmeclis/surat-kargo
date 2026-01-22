<?php

namespace FurkanMeclis\SuratKargo\Data;

class MuhasebeHesabiPointer extends Pointer
{

    /**
     * @param EntityReadState $ReadState
     * @param int $ObjId
     */
    public function __construct($ReadState, $ObjId)
    {
      parent::__construct($ReadState, $ObjId);
    }

}
