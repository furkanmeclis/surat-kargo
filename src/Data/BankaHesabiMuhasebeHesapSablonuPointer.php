<?php

namespace FurkanMeclis\SuratKargo\Data;

class BankaHesabiMuhasebeHesapSablonuPointer extends Pointer
{

    /**
     * @var BankaHesabiMuhasebeHesapSablonu $Value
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
     * @return BankaHesabiMuhasebeHesapSablonu
     */
    public function getValue()
    {
      return $this->Value;
    }

    /**
     * @param BankaHesabiMuhasebeHesapSablonu $Value
     * @return \FurkanMeclis\SuratKargo\Data\BankaHesabiMuhasebeHesapSablonuPointer
     */
    public function setValue($Value)
    {
      $this->Value = $Value;
      return $this;
    }

}
