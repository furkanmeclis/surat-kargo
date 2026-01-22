<?php

namespace FurkanMeclis\SuratKargo\Data;

class ArrayOfBankaHesabiMuhasebeSablonuSatiri implements \ArrayAccess, \Iterator, \Countable
{

    /**
     * @var BankaHesabiMuhasebeSablonuSatiri[] $BankaHesabiMuhasebeSablonuSatiri
     */
    protected $BankaHesabiMuhasebeSablonuSatiri = null;

    
    public function __construct()
    {
    
    }

    /**
     * @return BankaHesabiMuhasebeSablonuSatiri[]
     */
    public function getBankaHesabiMuhasebeSablonuSatiri()
    {
      return $this->BankaHesabiMuhasebeSablonuSatiri;
    }

    /**
     * @param BankaHesabiMuhasebeSablonuSatiri[] $BankaHesabiMuhasebeSablonuSatiri
     * @return \FurkanMeclis\SuratKargo\Data\ArrayOfBankaHesabiMuhasebeSablonuSatiri
     */
    public function setBankaHesabiMuhasebeSablonuSatiri(array $BankaHesabiMuhasebeSablonuSatiri = null)
    {
      $this->BankaHesabiMuhasebeSablonuSatiri = $BankaHesabiMuhasebeSablonuSatiri;
      return $this;
    }

    /**
     * ArrayAccess implementation
     *
     * @param mixed $offset An offset to check for
     * @return boolean true on success or false on failure
     */
    public function offsetExists($offset)
    {
      return isset($this->BankaHesabiMuhasebeSablonuSatiri[$offset]);
    }

    /**
     * ArrayAccess implementation
     *
     * @param mixed $offset The offset to retrieve
     * @return BankaHesabiMuhasebeSablonuSatiri
     */
    public function offsetGet($offset)
    {
      return $this->BankaHesabiMuhasebeSablonuSatiri[$offset];
    }

    /**
     * ArrayAccess implementation
     *
     * @param mixed $offset The offset to assign the value to
     * @param BankaHesabiMuhasebeSablonuSatiri $value The value to set
     * @return void
     */
    public function offsetSet($offset, $value)
    {
      if (!isset($offset)) {
        $this->BankaHesabiMuhasebeSablonuSatiri[] = $value;
      } else {
        $this->BankaHesabiMuhasebeSablonuSatiri[$offset] = $value;
      }
    }

    /**
     * ArrayAccess implementation
     *
     * @param mixed $offset The offset to unset
     * @return void
     */
    public function offsetUnset($offset)
    {
      unset($this->BankaHesabiMuhasebeSablonuSatiri[$offset]);
    }

    /**
     * Iterator implementation
     *
     * @return BankaHesabiMuhasebeSablonuSatiri Return the current element
     */
    public function current()
    {
      return current($this->BankaHesabiMuhasebeSablonuSatiri);
    }

    /**
     * Iterator implementation
     * Move forward to next element
     *
     * @return void
     */
    public function next()
    {
      next($this->BankaHesabiMuhasebeSablonuSatiri);
    }

    /**
     * Iterator implementation
     *
     * @return string|null Return the key of the current element or null
     */
    public function key()
    {
      return key($this->BankaHesabiMuhasebeSablonuSatiri);
    }

    /**
     * Iterator implementation
     *
     * @return boolean Return the validity of the current position
     */
    public function valid()
    {
      return $this->key() !== null;
    }

    /**
     * Iterator implementation
     * Rewind the Iterator to the first element
     *
     * @return void
     */
    public function rewind()
    {
      reset($this->BankaHesabiMuhasebeSablonuSatiri);
    }

    /**
     * Countable implementation
     *
     * @return BankaHesabiMuhasebeSablonuSatiri Return count of elements
     */
    public function count()
    {
      return count($this->BankaHesabiMuhasebeSablonuSatiri);
    }

}
