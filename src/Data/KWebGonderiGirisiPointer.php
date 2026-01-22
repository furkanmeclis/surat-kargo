<?php

namespace FurkanMeclis\SuratKargo\Data;

class KWebGonderiGirisiPointer extends Pointer
{

    /**
     * @var KWebGonderiGirisi $Value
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
     * @return KWebGonderiGirisi
     */
    public function getValue()
    {
      return $this->Value;
    }

    /**
     * @param KWebGonderiGirisi $Value
     * @return \FurkanMeclis\SuratKargo\Data\KWebGonderiGirisiPointer
     */
    public function setValue($Value)
    {
      $this->Value = $Value;
      return $this;
    }

}
