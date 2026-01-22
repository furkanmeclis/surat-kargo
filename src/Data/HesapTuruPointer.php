<?php

namespace FurkanMeclis\SuratKargo\Data;

class HesapTuruPointer extends Pointer
{

    /**
     * @var HesapTuru $Value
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
     * @return HesapTuru
     */
    public function getValue()
    {
      return $this->Value;
    }

    /**
     * @param HesapTuru $Value
     * @return \FurkanMeclis\SuratKargo\Data\HesapTuruPointer
     */
    public function setValue($Value)
    {
      $this->Value = $Value;
      return $this;
    }

}
