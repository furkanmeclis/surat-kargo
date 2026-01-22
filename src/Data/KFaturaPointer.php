<?php

namespace FurkanMeclis\SuratKargo\Data;

class KFaturaPointer extends Pointer
{

    /**
     * @var KFatura $Value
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
     * @return KFatura
     */
    public function getValue()
    {
      return $this->Value;
    }

    /**
     * @param KFatura $Value
     * @return \FurkanMeclis\SuratKargo\Data\KFaturaPointer
     */
    public function setValue($Value)
    {
      $this->Value = $Value;
      return $this;
    }

}
