<?php

namespace FurkanMeclis\SuratKargo\Data;

class OrtakBarkodOlusturResponse
{

    /**
     * @var ResultMesaj $OrtakBarkodOlusturResult
     */
    protected $OrtakBarkodOlusturResult = null;

    /**
     * @param ResultMesaj $OrtakBarkodOlusturResult
     */
    public function __construct($OrtakBarkodOlusturResult)
    {
      $this->OrtakBarkodOlusturResult = $OrtakBarkodOlusturResult;
    }

    /**
     * @return ResultMesaj
     */
    public function getOrtakBarkodOlusturResult()
    {
      return $this->OrtakBarkodOlusturResult;
    }

    /**
     * @param ResultMesaj $OrtakBarkodOlusturResult
     * @return \FurkanMeclis\SuratKargo\Data\OrtakBarkodOlusturResponse
     */
    public function setOrtakBarkodOlusturResult($OrtakBarkodOlusturResult)
    {
      $this->OrtakBarkodOlusturResult = $OrtakBarkodOlusturResult;
      return $this;
    }

}
