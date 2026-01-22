<?php

namespace FurkanMeclis\SuratKargo\Data;

class KullaniciPointer extends Pointer
{

    /**
     * @var Kullanici $Value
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
     * @return Kullanici
     */
    public function getValue()
    {
      return $this->Value;
    }

    /**
     * @param Kullanici $Value
     * @return \FurkanMeclis\SuratKargo\Data\KullaniciPointer
     */
    public function setValue($Value)
    {
      $this->Value = $Value;
      return $this;
    }

}
