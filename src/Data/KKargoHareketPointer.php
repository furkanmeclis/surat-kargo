<?php

namespace FurkanMeclis\SuratKargo\Data;

class KKargoHareketPointer extends Pointer
{

    /**
     * @var KKargoHareket $Value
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
     * @return KKargoHareket
     */
    public function getValue()
    {
      return $this->Value;
    }

    /**
     * @param KKargoHareket $Value
     * @return \FurkanMeclis\SuratKargo\Data\KKargoHareketPointer
     */
    public function setValue($Value)
    {
      $this->Value = $Value;
      return $this;
    }

}
