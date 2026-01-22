<?php

namespace FurkanMeclis\SuratKargo\Data;

class MLYPersonelFaaliyetPointer extends Pointer
{

    /**
     * @var MLYPersonelFaaliyet $Value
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
     * @return MLYPersonelFaaliyet
     */
    public function getValue()
    {
      return $this->Value;
    }

    /**
     * @param MLYPersonelFaaliyet $Value
     * @return \FurkanMeclis\SuratKargo\Data\MLYPersonelFaaliyetPointer
     */
    public function setValue($Value)
    {
      $this->Value = $Value;
      return $this;
    }

}
