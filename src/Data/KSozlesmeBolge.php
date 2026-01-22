<?php

namespace FurkanMeclis\SuratKargo\Data;

class KSozlesmeBolge extends Entity
{

    /**
     * @var KSubePointer $Sube
     */
    protected $Sube = null;

    /**
     * @var KSozlesmePointer $Sozlesme
     */
    protected $Sozlesme = null;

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
     * @return KSubePointer
     */
    public function getSube()
    {
      return $this->Sube;
    }

    /**
     * @param KSubePointer $Sube
     * @return \FurkanMeclis\SuratKargo\Data\KSozlesmeBolge
     */
    public function setSube($Sube)
    {
      $this->Sube = $Sube;
      return $this;
    }

    /**
     * @return KSozlesmePointer
     */
    public function getSozlesme()
    {
      return $this->Sozlesme;
    }

    /**
     * @param KSozlesmePointer $Sozlesme
     * @return \FurkanMeclis\SuratKargo\Data\KSozlesmeBolge
     */
    public function setSozlesme($Sozlesme)
    {
      $this->Sozlesme = $Sozlesme;
      return $this;
    }

}
