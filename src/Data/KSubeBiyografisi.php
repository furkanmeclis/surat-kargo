<?php

namespace FurkanMeclis\SuratKargo\Data;

class KSubeBiyografisi extends Entity
{

    /**
     * @var \DateTime $tarih
     */
    protected $tarih = null;

    /**
     * @var KSube $Sube
     */
    protected $Sube = null;

    /**
     * @var \DateTime $Tarih
     */
    protected $Tarih = null;

    /**
     * @var string $SubeBiyografisi
     */
    protected $SubeBiyografisi = null;

    /**
     * @var string $Goster
     */
    protected $Goster = null;

    /**
     * @param EntityReadState $ReadState
     * @param int $ObjId
     * @param boolean $Aktif
     * @param int $IsOther
     * @param boolean $usedObjIdForInsert
     * @param OncekiAylaraKayitGirisSiniriValidasyonAsamalari $ValidasyonAsamasi
     * @param boolean $KayitGirisSiniriKontroluUygula
     */
    public function __construct($ReadState, $ObjId, $Aktif, $IsOther, $usedObjIdForInsert, $ValidasyonAsamasi, $KayitGirisSiniriKontroluUygula)
    {
      parent::__construct($ReadState, $ObjId, $Aktif, $IsOther, $usedObjIdForInsert, $ValidasyonAsamasi, $KayitGirisSiniriKontroluUygula);
    }

    /**
     * @return \DateTime
     */
    public function getTarih()
    {
      if ($this->tarih == null) {
        return null;
      } else {
        try {
          return new \DateTime($this->tarih);
        } catch (\Exception $e) {
          return false;
        }
      }
    }

    /**
     * @param \DateTime $tarih
     * @return \FurkanMeclis\SuratKargo\Data\KSubeBiyografisi
     */
    public function setTarih(\DateTime $tarih = null)
    {
      if ($tarih == null) {
       $this->tarih = null;
      } else {
        $this->tarih = $tarih->format(\DateTime::ATOM);
      }
      return $this;
    }

    /**
     * @return KSube
     */
    public function getSube()
    {
      return $this->Sube;
    }

    /**
     * @param KSube $Sube
     * @return \FurkanMeclis\SuratKargo\Data\KSubeBiyografisi
     */
    public function setSube($Sube)
    {
      $this->Sube = $Sube;
      return $this;
    }

    /**
     * @return string
     */
    public function getSubeBiyografisi()
    {
      return $this->SubeBiyografisi;
    }

    /**
     * @param string $SubeBiyografisi
     * @return \FurkanMeclis\SuratKargo\Data\KSubeBiyografisi
     */
    public function setSubeBiyografisi($SubeBiyografisi)
    {
      $this->SubeBiyografisi = $SubeBiyografisi;
      return $this;
    }

    /**
     * @return string
     */
    public function getGoster()
    {
      return $this->Goster;
    }

    /**
     * @param string $Goster
     * @return \FurkanMeclis\SuratKargo\Data\KSubeBiyografisi
     */
    public function setGoster($Goster)
    {
      $this->Goster = $Goster;
      return $this;
    }

}
