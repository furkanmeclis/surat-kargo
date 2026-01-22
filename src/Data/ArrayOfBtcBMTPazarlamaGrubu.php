<?php

namespace FurkanMeclis\SuratKargo\Data;

class ArrayOfBtcBMTPazarlamaGrubu implements \ArrayAccess, \Iterator, \Countable
{

    /**
     * @var BtcBMTPazarlamaGrubu[] $BtcBMTPazarlamaGrubu
     */
    protected $BtcBMTPazarlamaGrubu = null;

    
    public function __construct()
    {
    
    }

    /**
     * @return BtcBMTPazarlamaGrubu[]
     */
    public function getBtcBMTPazarlamaGrubu()
    {
      return $this->BtcBMTPazarlamaGrubu;
    }

    /**
     * @param BtcBMTPazarlamaGrubu[] $BtcBMTPazarlamaGrubu
     * @return \FurkanMeclis\SuratKargo\Data\ArrayOfBtcBMTPazarlamaGrubu
     */
    public function setBtcBMTPazarlamaGrubu(array $BtcBMTPazarlamaGrubu = null)
    {
      $this->BtcBMTPazarlamaGrubu = $BtcBMTPazarlamaGrubu;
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
      return isset($this->BtcBMTPazarlamaGrubu[$offset]);
    }

    /**
     * ArrayAccess implementation
     *
     * @param mixed $offset The offset to retrieve
     * @return BtcBMTPazarlamaGrubu
     */
    public function offsetGet($offset)
    {
      return $this->BtcBMTPazarlamaGrubu[$offset];
    }

    /**
     * ArrayAccess implementation
     *
     * @param mixed $offset The offset to assign the value to
     * @param BtcBMTPazarlamaGrubu $value The value to set
     * @return void
     */
    public function offsetSet($offset, $value)
    {
      if (!isset($offset)) {
        $this->BtcBMTPazarlamaGrubu[] = $value;
      } else {
        $this->BtcBMTPazarlamaGrubu[$offset] = $value;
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
      unset($this->BtcBMTPazarlamaGrubu[$offset]);
    }

    /**
     * Iterator implementation
     *
     * @return BtcBMTPazarlamaGrubu Return the current element
     */
    public function current()
    {
      return current($this->BtcBMTPazarlamaGrubu);
    }

    /**
     * Iterator implementation
     * Move forward to next element
     *
     * @return void
     */
    public function next()
    {
      next($this->BtcBMTPazarlamaGrubu);
    }

    /**
     * Iterator implementation
     *
     * @return string|null Return the key of the current element or null
     */
    public function key()
    {
      return key($this->BtcBMTPazarlamaGrubu);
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
      reset($this->BtcBMTPazarlamaGrubu);
    }

    /**
     * Countable implementation
     *
     * @return BtcBMTPazarlamaGrubu Return count of elements
     */
    public function count()
    {
      return count($this->BtcBMTPazarlamaGrubu);
    }

}
