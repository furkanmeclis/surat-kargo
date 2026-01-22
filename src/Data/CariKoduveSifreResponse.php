<?php

namespace FurkanMeclis\SuratKargo\Data;

class CariKoduveSifreResponse
{

    /**
     * @var CariKoduveSifreResult $CariKoduveSifreResult
     */
    protected $CariKoduveSifreResult = null;

    /**
     * @param CariKoduveSifreResult $CariKoduveSifreResult
     */
    public function __construct($CariKoduveSifreResult)
    {
      $this->CariKoduveSifreResult = $CariKoduveSifreResult;
    }

    /**
     * @return CariKoduveSifreResult
     */
    public function getCariKoduveSifreResult()
    {
      return $this->CariKoduveSifreResult;
    }

    /**
     * @param CariKoduveSifreResult $CariKoduveSifreResult
     * @return \FurkanMeclis\SuratKargo\Data\CariKoduveSifreResponse
     */
    public function setCariKoduveSifreResult($CariKoduveSifreResult)
    {
      $this->CariKoduveSifreResult = $CariKoduveSifreResult;
      return $this;
    }

}
