<?php

namespace FurkanMeclis\SuratKargo\Data;

class KInterlandPointer extends Pointer
{

    /**
     * @var KInterland $Value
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
     * @return KInterland
     */
    public function getValue()
    {
      return $this->Value;
    }

    /**
     * @param KInterland $Value
     * @return \FurkanMeclis\SuratKargo\Data\KInterlandPointer
     */
    public function setValue($Value)
    {
      $this->Value = $Value;
      return $this;
    }

}
