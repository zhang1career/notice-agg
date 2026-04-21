CREATE TABLE `record`
(
    `id`             BIGINT(20) UNSIGNED NOT NULL AUTO_INCREMENT,
    `idem_key`       BIGINT(20) NULL DEFAULT NULL COMMENT 'idempotency key',
    `dk`             VARCHAR(128) NOT NULL DEFAULT '' COMMENT 'device key' COLLATE 'utf8mb4_unicode_ci',
    `subject`        VARCHAR(255) NOT NULL DEFAULT '' COLLATE 'utf8mb4_unicode_ci',
    `content`        TEXT NULL DEFAULT NULL COLLATE 'utf8mb4_unicode_ci',
    `status`         SMALLINT(5) UNSIGNED NOT NULL DEFAULT '0' COMMENT '0-failed, 1-delivered to keepcon',
    `provider_msg`   VARCHAR(512) NOT NULL DEFAULT '' COLLATE 'utf8mb4_unicode_ci',
    `keepcon_msg_id` BIGINT(20) UNSIGNED NULL DEFAULT NULL,
    `keepcon_seq`    BIGINT(20) UNSIGNED NULL DEFAULT NULL,
    `ext_id`         BIGINT(20) UNSIGNED NOT NULL DEFAULT '0',
    `ct`             BIGINT(20) UNSIGNED NOT NULL DEFAULT '0',
    `ut`             BIGINT(20) UNSIGNED NOT NULL DEFAULT '0',
    PRIMARY KEY (`id`) USING BTREE,
    UNIQUE INDEX `uni_notice_records_idem` (`idem_key`) USING BTREE,
    INDEX            `idx_notice_record_ext` (`ext_id`) USING BTREE,
    INDEX            `idx_notice_record_device` (`dk`) USING BTREE
) COLLATE='utf8mb4_unicode_ci'
ENGINE=InnoDB
;
