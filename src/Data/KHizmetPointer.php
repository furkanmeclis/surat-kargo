<?php

namespace FurkanMeclis\SuratKargo\Data;

class KHizmetPointer extends Pointer
{

    /**
     * @var KHizmet $Value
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
     * @return KHizmet
     */
    public function getValue()
    {
      return $this->Value;
    }

    /**
     * @param KHizmet $Value
     * @return \FurkanMeclis\SuratKargo\Data\KHizmetPointer
     */
    public function setValue($Value)
    {
      $this->Value = $Value;
      return $this;
    }

}
