<?php

namespace FurkanMeclis\SuratKargo\Data;

class GrupluTakipNoResponse
{

    /**
     * @var GrupluTakipNoResult $GrupluTakipNoResult
     */
    protected $GrupluTakipNoResult = null;

    /**
     * @param GrupluTakipNoResult $GrupluTakipNoResult
     */
    public function __construct($GrupluTakipNoResult)
    {
      $this->GrupluTakipNoResult = $GrupluTakipNoResult;
    }

    /**
     * @return GrupluTakipNoResult
     */
    public function getGrupluTakipNoResult()
    {
      return $this->GrupluTakipNoResult;
    }

    /**
     * @param GrupluTakipNoResult $GrupluTakipNoResult
     * @return \FurkanMeclis\SuratKargo\Data\GrupluTakipNoResponse
     */
    public function setGrupluTakipNoResult($GrupluTakipNoResult)
    {
      $this->GrupluTakipNoResult = $GrupluTakipNoResult;
      return $this;
    }

}
