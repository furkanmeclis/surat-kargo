<?php

namespace FurkanMeclis\SuratKargo\Data;

class KDesiKgKontrolPointer extends Pointer
{

    /**
     * @var KDesiKgKontrol $Value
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
     * @return KDesiKgKontrol
     */
    public function getValue()
    {
      return $this->Value;
    }

    /**
     * @param KDesiKgKontrol $Value
     * @return \FurkanMeclis\SuratKargo\Data\KDesiKgKontrolPointer
     */
    public function setValue($Value)
    {
      $this->Value = $Value;
      return $this;
    }

}
