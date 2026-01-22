<?php

namespace FurkanMeclis\SuratKargo\Data;

class KEvrakIptalPointer extends Pointer
{

    /**
     * @var KEvrakIptal $Value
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
     * @return KEvrakIptal
     */
    public function getValue()
    {
      return $this->Value;
    }

    /**
     * @param KEvrakIptal $Value
     * @return \FurkanMeclis\SuratKargo\Data\KEvrakIptalPointer
     */
    public function setValue($Value)
    {
      $this->Value = $Value;
      return $this;
    }

}
