<?php

namespace FurkanMeclis\SuratKargo\Data;

class KPersonelTicariPointer extends Pointer
{

    /**
     * @var KPersonelTicari $Value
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
     * @return KPersonelTicari
     */
    public function getValue()
    {
      return $this->Value;
    }

    /**
     * @param KPersonelTicari $Value
     * @return \FurkanMeclis\SuratKargo\Data\KPersonelTicariPointer
     */
    public function setValue($Value)
    {
      $this->Value = $Value;
      return $this;
    }

}
