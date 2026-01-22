<?php

namespace FurkanMeclis\SuratKargo\Data;

class MuhasebeHesapTuruPointer extends Pointer
{

    /**
     * @var MuhasebeHesapTuru $Value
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
     * @return MuhasebeHesapTuru
     */
    public function getValue()
    {
      return $this->Value;
    }

    /**
     * @param MuhasebeHesapTuru $Value
     * @return \FurkanMeclis\SuratKargo\Data\MuhasebeHesapTuruPointer
     */
    public function setValue($Value)
    {
      $this->Value = $Value;
      return $this;
    }

}
