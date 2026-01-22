<?php

namespace FurkanMeclis\SuratKargo\Data;

class SozlesmeyeGoreKargoTakipResponse
{

    /**
     * @var SozlesmeyeGoreKargoTakipResult $SozlesmeyeGoreKargoTakipResult
     */
    protected $SozlesmeyeGoreKargoTakipResult = null;

    /**
     * @param SozlesmeyeGoreKargoTakipResult $SozlesmeyeGoreKargoTakipResult
     */
    public function __construct($SozlesmeyeGoreKargoTakipResult)
    {
      $this->SozlesmeyeGoreKargoTakipResult = $SozlesmeyeGoreKargoTakipResult;
    }

    /**
     * @return SozlesmeyeGoreKargoTakipResult
     */
    public function getSozlesmeyeGoreKargoTakipResult()
    {
      return $this->SozlesmeyeGoreKargoTakipResult;
    }

    /**
     * @param SozlesmeyeGoreKargoTakipResult $SozlesmeyeGoreKargoTakipResult
     * @return \FurkanMeclis\SuratKargo\Data\SozlesmeyeGoreKargoTakipResponse
     */
    public function setSozlesmeyeGoreKargoTakipResult($SozlesmeyeGoreKargoTakipResult)
    {
      $this->SozlesmeyeGoreKargoTakipResult = $SozlesmeyeGoreKargoTakipResult;
      return $this;
    }

}
