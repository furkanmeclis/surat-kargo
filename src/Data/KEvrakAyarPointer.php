<?php

namespace FurkanMeclis\SuratKargo\Data;

class KEvrakAyarPointer extends Pointer
{

    /**
     * @var KEvrakAyar $Value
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
     * @return KEvrakAyar
     */
    public function getValue()
    {
      return $this->Value;
    }

    /**
     * @param KEvrakAyar $Value
     * @return \FurkanMeclis\SuratKargo\Data\KEvrakAyarPointer
     */
    public function setValue($Value)
    {
      $this->Value = $Value;
      return $this;
    }

}
