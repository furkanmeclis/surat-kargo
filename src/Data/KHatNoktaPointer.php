<?php

namespace FurkanMeclis\SuratKargo\Data;

class KHatNoktaPointer extends Pointer
{

    /**
     * @var KHatNokta $Value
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
     * @return KHatNokta
     */
    public function getValue()
    {
      return $this->Value;
    }

    /**
     * @param KHatNokta $Value
     * @return \FurkanMeclis\SuratKargo\Data\KHatNoktaPointer
     */
    public function setValue($Value)
    {
      $this->Value = $Value;
      return $this;
    }

}
