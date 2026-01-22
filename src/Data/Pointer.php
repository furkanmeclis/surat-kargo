<?php

namespace FurkanMeclis\SuratKargo\Data;

abstract class Pointer extends BaseEntity
{

    /**
     * @var int $ObjId
     */
    protected $ObjId = null;

    /**
     * @param EntityReadState $ReadState
     * @param int $ObjId
     */
    public function __construct($ReadState, $ObjId)
    {
      parent::__construct($ReadState);
      $this->ObjId = $ObjId;
    }

    /**
     * @return int
     */
    public function getObjId()
    {
      return $this->ObjId;
    }

    /**
     * @param int $ObjId
     * @return \FurkanMeclis\SuratKargo\Data\Pointer
     */
    public function setObjId($ObjId)
    {
      $this->ObjId = $ObjId;
      return $this;
    }

}
