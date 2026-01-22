<?php

namespace FurkanMeclis\SuratKargo\Data;

class SozlesmeyGoreKargoTakipTarihliResponse
{

    /**
     * @var SozlesmeyGoreKargoTakipTarihliResult $SozlesmeyGoreKargoTakipTarihliResult
     */
    protected $SozlesmeyGoreKargoTakipTarihliResult = null;

    /**
     * @param SozlesmeyGoreKargoTakipTarihliResult $SozlesmeyGoreKargoTakipTarihliResult
     */
    public function __construct($SozlesmeyGoreKargoTakipTarihliResult)
    {
      $this->SozlesmeyGoreKargoTakipTarihliResult = $SozlesmeyGoreKargoTakipTarihliResult;
    }

    /**
     * @return SozlesmeyGoreKargoTakipTarihliResult
     */
    public function getSozlesmeyGoreKargoTakipTarihliResult()
    {
      return $this->SozlesmeyGoreKargoTakipTarihliResult;
    }

    /**
     * @param SozlesmeyGoreKargoTakipTarihliResult $SozlesmeyGoreKargoTakipTarihliResult
     * @return \FurkanMeclis\SuratKargo\Data\SozlesmeyGoreKargoTakipTarihliResponse
     */
    public function setSozlesmeyGoreKargoTakipTarihliResult($SozlesmeyGoreKargoTakipTarihliResult)
    {
      $this->SozlesmeyGoreKargoTakipTarihliResult = $SozlesmeyGoreKargoTakipTarihliResult;
      return $this;
    }

}
