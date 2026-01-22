<?php

namespace FurkanMeclis\SuratKargo\Data;

class TakipNoTopluResponse
{

    /**
     * @var TakipNoTopluResult $TakipNoTopluResult
     */
    protected $TakipNoTopluResult = null;

    /**
     * @param TakipNoTopluResult $TakipNoTopluResult
     */
    public function __construct($TakipNoTopluResult)
    {
      $this->TakipNoTopluResult = $TakipNoTopluResult;
    }

    /**
     * @return TakipNoTopluResult
     */
    public function getTakipNoTopluResult()
    {
      return $this->TakipNoTopluResult;
    }

    /**
     * @param TakipNoTopluResult $TakipNoTopluResult
     * @return \FurkanMeclis\SuratKargo\Data\TakipNoTopluResponse
     */
    public function setTakipNoTopluResult($TakipNoTopluResult)
    {
      $this->TakipNoTopluResult = $TakipNoTopluResult;
      return $this;
    }

}
