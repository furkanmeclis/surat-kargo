<?php

namespace FurkanMeclis\SuratKargo\Data;

class IlcePointer extends Pointer
{

    /**
     * @var Ilce $Value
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
     * @return Ilce
     */
    public function getValue()
    {
      return $this->Value;
    }

    /**
     * @param Ilce $Value
     * @return \FurkanMeclis\SuratKargo\Data\IlcePointer
     */
    public function setValue($Value)
    {
      $this->Value = $Value;
      return $this;
    }

}
