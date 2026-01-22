<?php

namespace FurkanMeclis\SuratKargo\Data;

class KKOCariHareketiPointer extends Pointer
{

    /**
     * @var KKOCariHareketi $Value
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
     * @return KKOCariHareketi
     */
    public function getValue()
    {
      return $this->Value;
    }

    /**
     * @param KKOCariHareketi $Value
     * @return \FurkanMeclis\SuratKargo\Data\KKOCariHareketiPointer
     */
    public function setValue($Value)
    {
      $this->Value = $Value;
      return $this;
    }

}
