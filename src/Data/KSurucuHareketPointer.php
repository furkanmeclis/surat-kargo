<?php

namespace FurkanMeclis\SuratKargo\Data;

class KSurucuHareketPointer extends Pointer
{

    /**
     * @var KSurucuHareket $Value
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
     * @return KSurucuHareket
     */
    public function getValue()
    {
      return $this->Value;
    }

    /**
     * @param KSurucuHareket $Value
     * @return \FurkanMeclis\SuratKargo\Data\KSurucuHareketPointer
     */
    public function setValue($Value)
    {
      $this->Value = $Value;
      return $this;
    }

}
