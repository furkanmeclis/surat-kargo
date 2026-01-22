<?php

namespace FurkanMeclis\SuratKargo\Data;

class ArrayOfKCariMail implements \ArrayAccess, \Iterator, \Countable
{

    /**
     * @var KCariMail[] $KCariMail
     */
    protected $KCariMail = null;

    
    public function __construct()
    {
    
    }

    /**
     * @return KCariMail[]
     */
    public function getKCariMail()
    {
      return $this->KCariMail;
    }

    /**
     * @param KCariMail[] $KCariMail
     * @return \FurkanMeclis\SuratKargo\Data\ArrayOfKCariMail
     */
    public function setKCariMail(array $KCariMail = null)
    {
      $this->KCariMail = $KCariMail;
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
      return isset($this->KCariMail[$offset]);
    }

    /**
     * ArrayAccess implementation
     *
     * @param mixed $offset The offset to retrieve
     * @return KCariMail
     */
    public function offsetGet($offset)
    {
      return $this->KCariMail[$offset];
    }

    /**
     * ArrayAccess implementation
     *
     * @param mixed $offset The offset to assign the value to
     * @param KCariMail $value The value to set
     * @return void
     */
    public function offsetSet($offset, $value)
    {
      if (!isset($offset)) {
        $this->KCariMail[] = $value;
      } else {
        $this->KCariMail[$offset] = $value;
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
      unset($this->KCariMail[$offset]);
    }

    /**
     * Iterator implementation
     *
     * @return KCariMail Return the current element
     */
    public function current()
    {
      return current($this->KCariMail);
    }

    /**
     * Iterator implementation
     * Move forward to next element
     *
     * @return void
     */
    public function next()
    {
      next($this->KCariMail);
    }

    /**
     * Iterator implementation
     *
     * @return string|null Return the key of the current element or null
     */
    public function key()
    {
      return key($this->KCariMail);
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
      reset($this->KCariMail);
    }

    /**
     * Countable implementation
     *
     * @return KCariMail Return count of elements
     */
    public function count()
    {
      return count($this->KCariMail);
    }

}
