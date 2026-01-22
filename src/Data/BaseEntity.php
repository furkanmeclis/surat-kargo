<?php

namespace FurkanMeclis\SuratKargo\Data;

abstract class BaseEntity
{

    /**
     * @var EntityReadState $ReadState
     */
    protected $ReadState = null;

    /**
     * @param EntityReadState $ReadState
     */
    public function __construct($ReadState)
    {
      $this->ReadState = $ReadState;
    }

    /**
     * @return EntityReadState
     */
    public function getReadState()
    {
      return $this->ReadState;
    }

    /**
     * @param EntityReadState $ReadState
     * @return \FurkanMeclis\SuratKargo\Data\BaseEntity
     */
    public function setReadState($ReadState)
    {
      $this->ReadState = $ReadState;
      return $this;
    }

}
