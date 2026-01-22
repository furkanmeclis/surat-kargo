<?php

namespace FurkanMeclis\SuratKargo\Data;

class ModulPointer extends Pointer
{

    /**
     * @var Modul $Value
     */
    protected $Value = null;

    /**
     * @param EntityReadState $ReadState
     * @param int $ObjId
     */
    public function __construct($ReadState, $ObjId)
    {
      parent::__construct($ReadState, $ObjId);
    }

    /**
     * @return Modul
     */
    public function getValue()
    {
      return $this->Value;
    }

    /**
     * @param Modul $Value
     * @return \FurkanMeclis\SuratKargo\Data\ModulPointer
     */
    public function setValue($Value)
    {
      $this->Value = $Value;
      return $this;
    }

}
