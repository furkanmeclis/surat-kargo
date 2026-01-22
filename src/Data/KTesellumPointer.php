<?php

namespace FurkanMeclis\SuratKargo\Data;

class KTesellumPointer extends Pointer
{

    /**
     * @var KTesellum $Value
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
     * @return KTesellum
     */
    public function getValue()
    {
      return $this->Value;
    }

    /**
     * @param KTesellum $Value
     * @return \FurkanMeclis\SuratKargo\Data\KTesellumPointer
     */
    public function setValue($Value)
    {
      $this->Value = $Value;
      return $this;
    }

}
