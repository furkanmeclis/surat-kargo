<?php

namespace FurkanMeclis\SuratKargo\Data;

class EvrakIslemTuruPointer extends Pointer
{

    /**
     * @var EvrakIslemTuru $Value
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
     * @return EvrakIslemTuru
     */
    public function getValue()
    {
      return $this->Value;
    }

    /**
     * @param EvrakIslemTuru $Value
     * @return \FurkanMeclis\SuratKargo\Data\EvrakIslemTuruPointer
     */
    public function setValue($Value)
    {
      $this->Value = $Value;
      return $this;
    }

}
