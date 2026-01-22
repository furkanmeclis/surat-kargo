<?php

namespace FurkanMeclis\SuratKargo\Data;

class KCariPointer extends Pointer
{

    /**
     * @var KCari $Value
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
     * @return KCari
     */
    public function getValue()
    {
      return $this->Value;
    }

    /**
     * @param KCari $Value
     * @return \FurkanMeclis\SuratKargo\Data\KCariPointer
     */
    public function setValue($Value)
    {
      $this->Value = $Value;
      return $this;
    }

}
