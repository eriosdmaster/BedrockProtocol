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

namespace phpunit;

use InvalidArgumentException;
use PHPUnit\Framework\TestCase;
use pocketmine\network\mcpe\protocol\ChatPacket;
use pocketmine\network\mcpe\protocol\ClientboundMatchmakingStatePacket;
use pocketmine\network\mcpe\protocol\ClientboundMusicPlaybackFailurePacket;
use pocketmine\network\mcpe\protocol\ClientboundOnlineMusicPlaybackResponsePacket;
use pocketmine\network\mcpe\protocol\ClientboundPlayAudioContentPacket;
use pocketmine\network\mcpe\protocol\ClientboundStonecutterSetRecipePacket;
use pocketmine\network\mcpe\protocol\CommandBlockUpdatePacket;
use pocketmine\network\mcpe\protocol\NetworkSettingsPacket;
use pocketmine\network\mcpe\protocol\PacketPool;
use pocketmine\network\mcpe\protocol\PlayerToggleArmorVisibilityRequestPacket;
use pocketmine\network\mcpe\protocol\ProtocolInfo;
use pocketmine\network\mcpe\protocol\ResourcePackStackPacket;
use pocketmine\network\mcpe\protocol\ServerboundCursorItemDragPacket;
use pocketmine\network\mcpe\protocol\ServerboundMatchmakingCancelPacket;
use pocketmine\network\mcpe\protocol\ServerboundRegisterAudioContentPacket;
use pocketmine\network\mcpe\protocol\ServerboundRequestOnlineMusicPlaybackPacket;
use pocketmine\network\mcpe\protocol\ServerboundStonecutterSetRecipePacket;
use pocketmine\network\mcpe\protocol\SetPassengerOfBlockPacket;
use pocketmine\network\mcpe\protocol\types\AudioContentPlaybackType;
use pocketmine\network\mcpe\protocol\types\BuildPlatform;
use pocketmine\network\mcpe\protocol\types\command\CurrentCmdVersion as CommandCurrentCmdVersion;
use pocketmine\network\mcpe\protocol\types\DisconnectFailReason;
use pocketmine\network\mcpe\protocol\types\EditorPackType;
use pocketmine\network\mcpe\protocol\types\Experiments;
use pocketmine\network\mcpe\protocol\types\GameMode;
use pocketmine\network\mcpe\protocol\types\InputMode;
use pocketmine\network\mcpe\protocol\types\inventory\ContainerType;
use pocketmine\network\mcpe\protocol\types\inventory\ContainerUIIds;
use pocketmine\network\mcpe\protocol\types\inventory\CreativeItemCategory;
use pocketmine\network\mcpe\protocol\types\inventory\stackrequest\ItemStackRequestActionType;
use pocketmine\network\mcpe\protocol\types\MolangVersion;
use pocketmine\network\mcpe\protocol\types\PlayerAction;
use pocketmine\network\mcpe\protocol\types\PlayerAuthInputFlags;
use pocketmine\network\mcpe\protocol\types\SctpRecoveryProfile;
use pocketmine\network\mcpe\protocol\types\StringAttributeOperation;
use pocketmine\network\mcpe\protocol\VirtualContainerClosePacket;
use pocketmine\network\mcpe\protocol\VirtualContainerOpenPacket;

final class Bedrock12670ProtocolTest extends TestCase{

	public function testProtocolMetadata() : void{
		self::assertEquals(2259, ProtocolInfo::CURRENT_PROTOCOL);
		self::assertEquals('v26.70', ProtocolInfo::MINECRAFT_VERSION);
		self::assertEquals('1.26.70', ProtocolInfo::MINECRAFT_VERSION_NETWORK);
		self::assertEquals(0x161, ProtocolInfo::CLIENTBOUND_MATCHMAKING_STATE_PACKET);
		self::assertEquals(0x162, ProtocolInfo::SERVERBOUND_STONECUTTER_SET_RECIPE_PACKET);
		self::assertEquals(0x163, ProtocolInfo::CLIENTBOUND_STONECUTTER_SET_RECIPE_PACKET);
		self::assertEquals(0x164, ProtocolInfo::SERVERBOUND_MATCHMAKING_CANCEL_PACKET);
		self::assertEquals(0x165, ProtocolInfo::SET_PASSENGER_OF_BLOCK_PACKET);
		self::assertEquals(0x166, ProtocolInfo::SERVERBOUND_CURSOR_ITEM_DRAG_PACKET);
		self::assertEquals(0x167, ProtocolInfo::CLIENTBOUND_PLAY_AUDIO_CONTENT_PACKET);
		self::assertEquals(0x168, ProtocolInfo::SERVERBOUND_REGISTER_AUDIO_CONTENT_PACKET);
		self::assertEquals(0x169, ProtocolInfo::CHAT_PACKET);
		self::assertEquals(0x16a, ProtocolInfo::SERVERBOUND_REQUEST_ONLINE_MUSIC_PLAYBACK_PACKET);
		self::assertEquals(0x16b, ProtocolInfo::CLIENTBOUND_ONLINE_MUSIC_PLAYBACK_RESPONSE_PACKET);
		self::assertEquals(0x16c, ProtocolInfo::PLAYER_TOGGLE_ARMOR_VISIBILITY_REQUEST_PACKET);
		self::assertEquals(0x16d, ProtocolInfo::CLIENTBOUND_MUSIC_PLAYBACK_FAILURE_PACKET);
		self::assertEquals(0x16e, ProtocolInfo::VIRTUAL_CONTAINER_OPEN_PACKET);
		self::assertEquals(0x16f, ProtocolInfo::VIRTUAL_CONTAINER_CLOSE_PACKET);
	}

	public function testNetworkSettingsSctpRecoveryProfileDefaultsAndValidation() : void{
		$packet = NetworkSettingsPacket::create(256, NetworkSettingsPacket::COMPRESS_EVERYTHING, false, 0, 0.0, NetworkSettingsPacket::SCTP_RECOVERY_PROFILE_DEFAULT);
		self::assertEquals(NetworkSettingsPacket::SCTP_RECOVERY_PROFILE_DEFAULT, $packet->getSctpRecoveryProfile());

		$this->expectException(InvalidArgumentException::class);
		NetworkSettingsPacket::create(256, NetworkSettingsPacket::COMPRESS_EVERYTHING, false, 0, 0.0, 3);
	}

	public function testProtocol2259SupportingEnums() : void{
		self::assertEquals(5, InputMode::GAME_PAD_AND_MOUSE);
		self::assertEquals(38, PlayerAction::SWAP_OFFHAND);
		self::assertEquals(65, PlayerAuthInputFlags::SWAP_OFFHAND);
		self::assertEquals(66, PlayerAuthInputFlags::NUMBER_OF_FLAGS);
		self::assertEquals(18, ItemStackRequestActionType::CRAFTING_DISC_PRESS);
		self::assertEquals(71, ContainerUIIds::VIRTUAL);
		self::assertEquals(1, BuildPlatform::GOOGLE);
		self::assertEquals(-1, GameMode::UNDEFINED);
		self::assertEquals(0, GameMode::WORLD_DEFAULT);
		self::assertEquals(13, MolangVersion::LATEST);
		self::assertEquals(14, MolangVersion::NUM_VALID_VERSIONS);
		self::assertEquals(57, CommandCurrentCmdVersion::LATEST);
		self::assertEquals(58, CommandCurrentCmdVersion::COUNT);
		self::assertEquals(150, DisconnectFailReason::SUB_CLIENT_LOGIN_NOT_BOUND);
		self::assertEquals(159, DisconnectFailReason::BROKEN_DATA);
		self::assertEquals(2, AudioContentPlaybackType::CONCURRENT_MUSIC);
		self::assertEquals(3, EditorPackType::ALL);
		self::assertEquals(2, SctpRecoveryProfile::BALANCED);
		self::assertEquals(0, StringAttributeOperation::OVERRIDE);
		self::assertEquals(38, ContainerType::DISC_PRESS);
		self::assertEquals(39, ContainerType::VIRTUAL_CONTAINER);
		self::assertEquals(5, CreativeItemCategory::ITEM_COMMAND_ONLY);
		self::assertEquals(6, CreativeItemCategory::UNDEFINED);
	}

	public function testEditorPackTypeFlagsAndCommandBlockRawOutputField() : void{
		self::assertEquals(0, ResourcePackStackPacket::EDITOR_PACK_TYPE_NONE);
		self::assertEquals(1, ResourcePackStackPacket::EDITOR_PACK_TYPE_CORE);
		self::assertEquals(2, ResourcePackStackPacket::EDITOR_PACK_TYPE_ANNOTATION);
		self::assertEquals(3, ResourcePackStackPacket::EDITOR_PACK_TYPE_ALL);

		$packet = new CommandBlockUpdatePacket();
		self::assertFalse($packet->lastOutputIsRawMessage);

		$this->expectException(InvalidArgumentException::class);
		ResourcePackStackPacket::create([], false, ProtocolInfo::MINECRAFT_VERSION_NETWORK, new Experiments([], false), 4);
	}

	public function testRemovedVolumeEntityPacketsAreNotRegistered() : void{
		self::assertNull(PacketPool::getInstance()->getPacketById(0xa6));
		self::assertNull(PacketPool::getInstance()->getPacketById(0xa7));
	}

	public function testImplementedPacketsAreRegistered() : void{
		$pool = PacketPool::getInstance();
		self::assertInstanceOf(ClientboundMatchmakingStatePacket::class, $pool->getPacketById(0x161));
		self::assertInstanceOf(ServerboundStonecutterSetRecipePacket::class, $pool->getPacketById(0x162));
		self::assertInstanceOf(ClientboundStonecutterSetRecipePacket::class, $pool->getPacketById(0x163));
		self::assertInstanceOf(ServerboundMatchmakingCancelPacket::class, $pool->getPacketById(0x164));
		self::assertInstanceOf(SetPassengerOfBlockPacket::class, $pool->getPacketById(0x165));
		self::assertInstanceOf(ServerboundCursorItemDragPacket::class, $pool->getPacketById(0x166));
		self::assertInstanceOf(ClientboundPlayAudioContentPacket::class, $pool->getPacketById(0x167));
		self::assertInstanceOf(ServerboundRegisterAudioContentPacket::class, $pool->getPacketById(0x168));
		self::assertInstanceOf(ServerboundRequestOnlineMusicPlaybackPacket::class, $pool->getPacketById(0x16a));
		self::assertInstanceOf(ClientboundOnlineMusicPlaybackResponsePacket::class, $pool->getPacketById(0x16b));
		self::assertInstanceOf(ClientboundMusicPlaybackFailurePacket::class, $pool->getPacketById(0x16d));
		self::assertInstanceOf(PlayerToggleArmorVisibilityRequestPacket::class, $pool->getPacketById(0x16c));
		self::assertInstanceOf(ChatPacket::class, $pool->getPacketById(0x169));
		self::assertInstanceOf(VirtualContainerOpenPacket::class, $pool->getPacketById(0x16e));
		self::assertInstanceOf(VirtualContainerClosePacket::class, $pool->getPacketById(0x16f));
	}
}
