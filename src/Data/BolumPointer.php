<?php

namespace FurkanMeclis\SuratKargo\Data;

class BolumPointer extends Pointer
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
