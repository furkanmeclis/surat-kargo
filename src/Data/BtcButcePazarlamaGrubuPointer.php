<?php

namespace FurkanMeclis\SuratKargo\Data;

class BtcButcePazarlamaGrubuPointer extends Pointer
{

    /**
     * @var BtcButcePazarlamaGrubu $Value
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
     * @return BtcButcePazarlamaGrubu
     */
    public function getValue()
    {
      return $this->Value;
    }

    /**
     * @param BtcButcePazarlamaGrubu $Value
     * @return \FurkanMeclis\SuratKargo\Data\BtcButcePazarlamaGrubuPointer
     */
    public function setValue($Value)
    {
      $this->Value = $Value;
      return $this;
    }

}
