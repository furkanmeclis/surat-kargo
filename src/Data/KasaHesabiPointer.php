<?php

namespace FurkanMeclis\SuratKargo\Data;

class KasaHesabiPointer extends Pointer
{

    /**
     * @var KasaHesabi $Value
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
     * @return KasaHesabi
     */
    public function getValue()
    {
      return $this->Value;
    }

    /**
     * @param KasaHesabi $Value
     * @return \FurkanMeclis\SuratKargo\Data\KasaHesabiPointer
     */
    public function setValue($Value)
    {
      $this->Value = $Value;
      return $this;
    }

}
