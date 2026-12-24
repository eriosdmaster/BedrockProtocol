<?php

/*
 * This file is part of BedrockProtocol.
 * Copyright (C) 2014-2022 PocketMine Team <https://github.com/pmmp/BedrockProtocol>
 *
 * BedrockProtocol is free software: you can redistribute it and/or modify
 * it under the terms of the GNU Lesser General Public License as published by
 * the Free Software Foundation, either version 3 of the License, or
 * (at your option) any later version.
 */

declare(strict_types=1);

namespace pocketmine\network\mcpe\protocol;

use pmmp\encoding\Byte;
use pmmp\encoding\ByteBufferReader;
use pmmp\encoding\ByteBufferWriter;
use pocketmine\network\mcpe\protocol\types\CursorItemDragState;
use function call_user_func;
use function method_exists;

final class ServerboundCursorItemDragPacket extends DataPacket implements ServerboundPacket{
	public const NETWORK_ID = ProtocolInfo::SERVERBOUND_CURSOR_ITEM_DRAG_PACKET;
	public const STATE_START = CursorItemDragState::START;
	public const STATE_STOP = CursorItemDragState::STOP;
	public int $state;

	public static function create(int $state) : self{
		if($state !== self::STATE_START && $state !== self::STATE_STOP){
			throw new \InvalidArgumentException("Invalid cursor drag state: $state");
		}
		$result = new self;
		$result->state = $state;
		return $result;
	}

	protected function decodePayload(ByteBufferReader $in) : void{
		$this->state = Byte::readUnsigned($in);
		if($this->state !== self::STATE_START && $this->state !== self::STATE_STOP){
			throw new PacketDecodeException("Invalid cursor drag state: " . $this->state);
		}
	}

	protected function encodePayload(ByteBufferWriter $out) : void{ Byte::writeUnsigned($out, $this->state); }
	public function handle(PacketHandlerInterface $handler) : bool{
		return method_exists($handler, "handleServerboundCursorItemDrag") ? (bool) call_user_func([$handler, "handleServerboundCursorItemDrag"], $this) : false;
	}
}
