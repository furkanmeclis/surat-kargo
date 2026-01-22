<?php

namespace FurkanMeclis\SuratKargo\Data;

class RiskKontrolPointer extends Pointer
{

    /**
     * @var RiskKontrol $Value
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
     * @return RiskKontrol
     */
    public function getValue()
    {
      return $this->Value;
    }

    /**
     * @param RiskKontrol $Value
     * @return \FurkanMeclis\SuratKargo\Data\RiskKontrolPointer
     */
    public function setValue($Value)
    {
      $this->Value = $Value;
      return $this;
    }

}
