<?php

namespace FurkanMeclis\SuratKargo\Data;

class KasaMuhasebeHesapSablonuPointer extends Pointer
{

    /**
     * @var KasaMuhasebeHesapSablonu $Value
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
     * @return KasaMuhasebeHesapSablonu
     */
    public function getValue()
    {
      return $this->Value;
    }

    /**
     * @param KasaMuhasebeHesapSablonu $Value
     * @return \FurkanMeclis\SuratKargo\Data\KasaMuhasebeHesapSablonuPointer
     */
    public function setValue($Value)
    {
      $this->Value = $Value;
      return $this;
    }

}
