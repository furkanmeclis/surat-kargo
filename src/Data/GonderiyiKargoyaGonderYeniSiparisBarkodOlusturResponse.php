<?php

namespace FurkanMeclis\SuratKargo\Data;

class GonderiyiKargoyaGonderYeniSiparisBarkodOlusturResponse
{

    /**
     * @var MesajTipi $GonderiyiKargoyaGonderYeniSiparisBarkodOlusturResult
     */
    protected $GonderiyiKargoyaGonderYeniSiparisBarkodOlusturResult = null;

    /**
     * @param MesajTipi $GonderiyiKargoyaGonderYeniSiparisBarkodOlusturResult
     */
    public function __construct($GonderiyiKargoyaGonderYeniSiparisBarkodOlusturResult)
    {
      $this->GonderiyiKargoyaGonderYeniSiparisBarkodOlusturResult = $GonderiyiKargoyaGonderYeniSiparisBarkodOlusturResult;
    }

    /**
     * @return MesajTipi
     */
    public function getGonderiyiKargoyaGonderYeniSiparisBarkodOlusturResult()
    {
      return $this->GonderiyiKargoyaGonderYeniSiparisBarkodOlusturResult;
    }

    /**
     * @param MesajTipi $GonderiyiKargoyaGonderYeniSiparisBarkodOlusturResult
     * @return \FurkanMeclis\SuratKargo\Data\GonderiyiKargoyaGonderYeniSiparisBarkodOlusturResponse
     */
    public function setGonderiyiKargoyaGonderYeniSiparisBarkodOlusturResult($GonderiyiKargoyaGonderYeniSiparisBarkodOlusturResult)
    {
      $this->GonderiyiKargoyaGonderYeniSiparisBarkodOlusturResult = $GonderiyiKargoyaGonderYeniSiparisBarkodOlusturResult;
      return $this;
    }

}
