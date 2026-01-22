<?php

namespace FurkanMeclis\SuratKargo\Data;

class TakipNoResponse
{

    /**
     * @var TakipNoResult $TakipNoResult
     */
    protected $TakipNoResult = null;

    /**
     * @param TakipNoResult $TakipNoResult
     */
    public function __construct($TakipNoResult)
    {
      $this->TakipNoResult = $TakipNoResult;
    }

    /**
     * @return TakipNoResult
     */
    public function getTakipNoResult()
    {
      return $this->TakipNoResult;
    }

    /**
     * @param TakipNoResult $TakipNoResult
     * @return \FurkanMeclis\SuratKargo\Data\TakipNoResponse
     */
    public function setTakipNoResult($TakipNoResult)
    {
      $this->TakipNoResult = $TakipNoResult;
      return $this;
    }

}
