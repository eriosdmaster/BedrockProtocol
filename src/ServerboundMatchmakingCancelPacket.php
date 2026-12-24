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

use pmmp\encoding\ByteBufferReader;
use pmmp\encoding\ByteBufferWriter;
use function call_user_func;
use function method_exists;

final class ServerboundMatchmakingCancelPacket extends DataPacket implements ServerboundPacket{
	public const NETWORK_ID = ProtocolInfo::SERVERBOUND_MATCHMAKING_CANCEL_PACKET;
	protected function decodePayload(ByteBufferReader $in) : void{}
	protected function encodePayload(ByteBufferWriter $out) : void{}
	public function handle(PacketHandlerInterface $handler) : bool{
		return method_exists($handler, "handleServerboundMatchmakingCancel") ? (bool) call_user_func([$handler, "handleServerboundMatchmakingCancel"], $this) : false;
	}
}
