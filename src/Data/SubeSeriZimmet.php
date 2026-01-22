<?php

namespace FurkanMeclis\SuratKargo\Data;

class SubeSeriZimmet extends SeriZimmet
{

    /**
     * @var KSubePointer $Sube
     */
    protected $Sube = null;

    /**
     * @var \DateTime $EvrakBasimTarihi
     */
    protected $EvrakBasimTarihi = null;

    /**
     * @param EntityReadState $ReadState
     * @param int $ObjId
     * @param boolean $Aktif
     * @param int $IsOther
     * @param boolean $usedObjIdForInsert
     * @param OncekiAylaraKayitGirisSiniriValidasyonAsamalari $ValidasyonAsamasi
     * @param boolean $KayitGirisSiniriKontroluUygula
     * @param float $BaslangicSira
     * @param float $BitisSira
     * @param float $SonKullanilanSira
     * @param ZimmetDurum $ZimmetDurumu
     * @param ZimmetTuru $Kaynak
     * @param \DateTime $EvrakBasimTarihi
     */
    public function __construct($ReadState, $ObjId, $Aktif, $IsOther, $usedObjIdForInsert, $ValidasyonAsamasi, $KayitGirisSiniriKontroluUygula, $BaslangicSira, $BitisSira, $SonKullanilanSira, $ZimmetDurumu, $Kaynak, \DateTime $EvrakBasimTarihi)
    {
      parent::__construct($ReadState, $ObjId, $Aktif, $IsOther, $usedObjIdForInsert, $ValidasyonAsamasi, $KayitGirisSiniriKontroluUygula, $BaslangicSira, $BitisSira, $SonKullanilanSira, $ZimmetDurumu, $Kaynak);
      $this->EvrakBasimTarihi = $EvrakBasimTarihi->format(\DateTime::ATOM);
    }

    /**
     * @return KSubePointer
     */
    public function getSube()
    {
      return $this->Sube;
    }

    /**
     * @param KSubePointer $Sube
     * @return \FurkanMeclis\SuratKargo\Data\SubeSeriZimmet
     */
    public function setSube($Sube)
    {
      $this->Sube = $Sube;
      return $this;
    }

    /**
     * @return \DateTime
     */
    public function getEvrakBasimTarihi()
    {
      if ($this->EvrakBasimTarihi == null) {
        return null;
      } else {
        try {
          return new \DateTime($this->EvrakBasimTarihi);
        } catch (\Exception $e) {
          return false;
        }
      }
    }

    /**
     * @param \DateTime $EvrakBasimTarihi
     * @return \FurkanMeclis\SuratKargo\Data\SubeSeriZimmet
     */
    public function setEvrakBasimTarihi(\DateTime $EvrakBasimTarihi)
    {
      $this->EvrakBasimTarihi = $EvrakBasimTarihi->format(\DateTime::ATOM);
      return $this;
    }

}
