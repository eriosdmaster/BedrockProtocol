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
use pocketmine\network\mcpe\protocol\serializer\CommonTypes;
use pocketmine\network\mcpe\protocol\PacketDecodeException;
use pocketmine\network\mcpe\protocol\types\AudioContentPlaybackType;

final class ClientboundPlayAudioContentPacket extends DataPacket implements ClientboundPacket{
	public const NETWORK_ID = ProtocolInfo::CLIENTBOUND_PLAY_AUDIO_CONTENT_PACKET;

	public const PLAYBACK_TYPE_MUSIC = AudioContentPlaybackType::MUSIC;
	public const PLAYBACK_TYPE_SOUND = AudioContentPlaybackType::SOUND;
	public const PLAYBACK_TYPE_CONCURRENT_MUSIC = AudioContentPlaybackType::CONCURRENT_MUSIC;

	public string $sharedMetadata;
	public string $playbackContent;
	public int $playbackType;
	public PlaySoundPacket $playSound;

	public static function create(string $sharedMetadata, string $playbackContent, int $playbackType, PlaySoundPacket $playSound) : self{
		if($playbackType < self::PLAYBACK_TYPE_MUSIC || $playbackType > self::PLAYBACK_TYPE_CONCURRENT_MUSIC){
			throw new \\InvalidArgumentException("Invalid audio playback type: $playbackType");
		}
		$result = new self;
		$result->sharedMetadata = $sharedMetadata;
		$result->playbackContent = $playbackContent;
		$result->playbackType = $playbackType;
		$result->playSound = $playSound;
		return $result;
	}

	protected function decodePayload(ByteBufferReader $in) : void{
		$this->sharedMetadata = CommonTypes::getString($in);
		$this->playbackContent = CommonTypes::getString($in);
		$this->playbackType = Byte::readUnsigned($in);
		if($this->playbackType > self::PLAYBACK_TYPE_CONCURRENT_MUSIC){
			throw new PacketDecodeException("Invalid audio playback type: " . $this->playbackType);
		}
		$this->playSound = PlaySoundPacket::readPayload($in);
	}

	protected function encodePayload(ByteBufferWriter $out) : void{
		CommonTypes::putString($out, $this->sharedMetadata);
		CommonTypes::putString($out, $this->playbackContent);
		Byte::writeUnsigned($out, $this->playbackType);
		$this->playSound->writePayload($out);
	}

	public function handle(PacketHandlerInterface $handler) : bool{
		// The legacy PocketMine handler interface has no dedicated audio-content callback yet.
		return false;
	}
}
