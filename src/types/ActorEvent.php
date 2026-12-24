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

namespace pocketmine\network\mcpe\protocol\types;

final class ActorEvent{
	private function __construct(){
		//NOOP
	}

	public const NONE = 0;
	public const JUMP = 1;
	public const HURT = 2;
	public const DEATH = 3;
	public const START_ATTACKING = 4;
	public const STOP_ATTACKING = 5;
	public const TAMING_FAILED = 6;
	public const TAMING_SUCCEEDED = 7;
	public const SHAKE_WETNESS = 8;
	public const HURT_ANIMATION = 2;
	public const DEATH_ANIMATION = 3;
	public const ARM_SWING = 4;
	public const STOP_ATTACK = 5;
	public const TAME_FAIL = 6;
	public const TAME_SUCCESS = 7;
	public const SHAKE_WET = 8;
	public const USE_ITEM = 9;
	public const EAT_GRASS = 10;
	public const EAT_GRASS_ANIMATION = self::EAT_GRASS;
	public const FISH_HOOK_BUBBLE = 11;
	public const FISH_HOOK_POSITION = 12;
	public const FISH_HOOK_HOOK = 13;
	public const FISH_HOOK_TEASE = 14;
	public const SQUID_INK_CLOUD = 15;
	public const ZOMBIE_VILLAGER_CURE = 16;
	public const PLAY_AMBIENT_SOUND = 17;
	public const RESPAWN = 18;
	public const IRON_GOLEM_OFFER_FLOWER = 19;
	public const IRON_GOLEM_WITHDRAW_FLOWER = 20;
	public const LOVE_PARTICLES = 21; //breeding
	public const VILLAGER_ANGRY = 22;
	public const VILLAGER_HAPPY = 23;
	public const WITCH_SPELL_PARTICLES = 24;
	public const FIREWORK_PARTICLES = 25;
	public const IN_LOVE_PARTICLES = 26;
	public const SILVERFISH_SPAWN_ANIMATION = 27;
	public const GUARDIAN_ATTACK = 28;
	public const WITCH_DRINK_POTION = 29;
	public const WITCH_THROW_POTION = 30;
	public const MINECART_TNT_PRIME_FUSE = 31;
	public const CREEPER_PRIME_FUSE = 32;
	public const AIR_SUPPLY_EXPIRED = 33;
	public const PLAYER_ADD_XP_LEVELS = 34;
	public const ELDER_GUARDIAN_CURSE = 35;
	public const AGENT_ARM_SWING = 36;
	public const ENDER_DRAGON_DEATH = 37;
	public const DUST_PARTICLES = 38; //not sure what this is
	public const ARROW_SHAKE = 39;

	public const FEED = 57;
	public const EATING_ITEM = self::FEED;

	public const BABY_AGE = 60;
	public const BABY_ANIMAL_FEED = self::BABY_AGE; //green particles, like bonemeal on crops
	public const INSTANT_DEATH = 61;
	public const DEATH_SMOKE_CLOUD = self::INSTANT_DEATH;
	public const NOTIFY_TRADE = 62;
	public const COMPLETE_TRADE = self::NOTIFY_TRADE;
	public const LEASH_DESTROYED = 63;
	public const REMOVE_LEASH = self::LEASH_DESTROYED; //data 1 = cut leash
	public const CARAVAN_UPDATED = 64;
	public const TALISMAN_ACTIVATE = 65;
	public const CONSUME_TOTEM = self::TALISMAN_ACTIVATE;
	public const DEPRECATED_UPDATE_STRUCTURE_FEATURE = 66; //mojang...
	public const PLAYER_SPAWNED_MOB = 67;
	public const ENTITY_SPAWN = self::PLAYER_SPAWNED_MOB; //used for MinecraftEventing stuff, not needed
	public const PUKE = 68;
	public const DRAGON_PUKE = self::PUKE; //they call this puke particles
	public const UPDATE_STACK_SIZE = 69;
	public const ITEM_ENTITY_MERGE = self::UPDATE_STACK_SIZE;
	public const START_SWIMMING = 70;
	public const START_SWIM = self::START_SWIMMING;
	public const BALLOON_POP = 71;
	public const TREASURE_HUNT = 72;
	public const SUMMON_AGENT = 73;
	public const AGENT_SUMMON = self::SUMMON_AGENT;
	public const FINISHED_CHARGING_ITEM = 74;
	public const CHARGED_ITEM = self::FINISHED_CHARGING_ITEM;
	public const FALL = 75;
	public const ACTOR_GROW_UP = 76;
	public const GROW_UP = self::ACTOR_GROW_UP;
	public const VIBRATION_DETECTED = 77;
	public const DRINK_MILK = 78;
	public const SHAKE_WETNESS_STOP = 79;
	public const KINETIC_DAMAGE_DEALT = 80;
	public const HURT_WITHOUT_RECEIVING_DAMAGE = 81;

	//TODO: add more events
}
