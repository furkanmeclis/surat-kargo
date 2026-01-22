<?php

namespace FurkanMeclis\SuratKargo\Data;

class KSurucuHareket extends Entity
{

    /**
     * @var KSurucuPointer $Surucu
     */
    protected $Surucu = null;

    /**
     * @var KAracSeferAyakPointer $AracSeferAyak
     */
    protected $AracSeferAyak = null;

    /**
     * @var \DateTime $HareketTar
     */
    protected $HareketTar = null;

    /**
     * @var AracHareketTip $HareketTip
     */
    protected $HareketTip = null;

    /**
     * @var KSubePointer $HareketSube
     */
    protected $HareketSube = null;

    /**
     * @var KSevkAdresPointer $HareketYer
     */
    protected $HareketYer = null;

    /**
     * @var string $Aciklama
     */
    protected $Aciklama = null;

    /**
     * @param EntityReadState $ReadState
     * @param int $ObjId
     * @param boolean $Aktif
     * @param int $IsOther
     * @param boolean $usedObjIdForInsert
     * @param OncekiAylaraKayitGirisSiniriValidasyonAsamalari $ValidasyonAsamasi
     * @param boolean $KayitGirisSiniriKontroluUygula
     * @param \DateTime $HareketTar
     * @param AracHareketTip $HareketTip
     */
    public function __construct($ReadState, $ObjId, $Aktif, $IsOther, $usedObjIdForInsert, $ValidasyonAsamasi, $KayitGirisSiniriKontroluUygula, \DateTime $HareketTar, $HareketTip)
    {
      parent::__construct($ReadState, $ObjId, $Aktif, $IsOther, $usedObjIdForInsert, $ValidasyonAsamasi, $KayitGirisSiniriKontroluUygula);
      $this->HareketTar = $HareketTar->format(\DateTime::ATOM);
      $this->HareketTip = $HareketTip;
    }

    /**
     * @return KSurucuPointer
     */
    public function getSurucu()
    {
      return $this->Surucu;
    }

    /**
     * @param KSurucuPointer $Surucu
     * @return \FurkanMeclis\SuratKargo\Data\KSurucuHareket
     */
    public function setSurucu($Surucu)
    {
      $this->Surucu = $Surucu;
      return $this;
    }

    /**
     * @return KAracSeferAyakPointer
     */
    public function getAracSeferAyak()
    {
      return $this->AracSeferAyak;
    }

    /**
     * @param KAracSeferAyakPointer $AracSeferAyak
     * @return \FurkanMeclis\SuratKargo\Data\KSurucuHareket
     */
    public function setAracSeferAyak($AracSeferAyak)
    {
      $this->AracSeferAyak = $AracSeferAyak;
      return $this;
    }

    /**
     * @return \DateTime
     */
    public function getHareketTar()
    {
      if ($this->HareketTar == null) {
        return null;
      } else {
        try {
          return new \DateTime($this->HareketTar);
        } catch (\Exception $e) {
          return false;
        }
      }
    }

    /**
     * @param \DateTime $HareketTar
     * @return \FurkanMeclis\SuratKargo\Data\KSurucuHareket
     */
    public function setHareketTar(\DateTime $HareketTar)
    {
      $this->HareketTar = $HareketTar->format(\DateTime::ATOM);
      return $this;
    }

    /**
     * @return AracHareketTip
     */
    public function getHareketTip()
    {
      return $this->HareketTip;
    }

    /**
     * @param AracHareketTip $HareketTip
     * @return \FurkanMeclis\SuratKargo\Data\KSurucuHareket
     */
    public function setHareketTip($HareketTip)
    {
      $this->HareketTip = $HareketTip;
      return $this;
    }

    /**
     * @return KSubePointer
     */
    public function getHareketSube()
    {
      return $this->HareketSube;
    }

    /**
     * @param KSubePointer $HareketSube
     * @return \FurkanMeclis\SuratKargo\Data\KSurucuHareket
     */
    public function setHareketSube($HareketSube)
    {
      $this->HareketSube = $HareketSube;
      return $this;
    }

    /**
     * @return KSevkAdresPointer
     */
    public function getHareketYer()
    {
      return $this->HareketYer;
    }

    /**
     * @param KSevkAdresPointer $HareketYer
     * @return \FurkanMeclis\SuratKargo\Data\KSurucuHareket
     */
    public function setHareketYer($HareketYer)
    {
      $this->HareketYer = $HareketYer;
      return $this;
    }

    /**
     * @return string
     */
    public function getAciklama()
    {
      return $this->Aciklama;
    }

    /**
     * @param string $Aciklama
     * @return \FurkanMeclis\SuratKargo\Data\KSurucuHareket
     */
    public function setAciklama($Aciklama)
    {
      $this->Aciklama = $Aciklama;
      return $this;
    }

}
