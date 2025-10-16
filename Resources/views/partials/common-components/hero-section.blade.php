@php
    $Guide = $Guide ?? '';
    $heading1 = $heading1 ?? '';
    $heading2 = $heading2 ?? '';
    $ResultHeadStyle = $ResultHeadStyle ?? '';
    $stats = [
        [
            'icon' => '<svg width="55" height="54" viewBox="0 0 78 77" fill="none" xmlns="http://www.w3.org/2000/svg">
                            <path d="M41.1472 2.9139L44.413 11.56H50.7729C51.0935 11.5472 51.4103 11.6339 51.68 11.8083C51.9496 11.9828 52.1589 12.2364 52.2793 12.5345C52.3997 12.8327 52.4253 13.1608 52.3526 13.4741C52.2799 13.7873 52.1124 14.0705 51.8731 14.2848L46.3527 18.1441L49.4119 25.184C49.5468 25.5063 49.5772 25.8631 49.4988 26.2038C49.4203 26.5444 49.237 26.8517 48.9746 27.0822C48.7123 27.3127 48.3843 27.4546 48.0371 27.488C47.6898 27.5214 47.3409 27.4445 47.0396 27.2682L39.6463 23.1029L32.2561 27.2682C31.9548 27.4445 31.6059 27.5214 31.2586 27.488C30.9114 27.4546 30.5834 27.3127 30.3211 27.0822C30.0587 26.8517 29.8754 26.5444 29.7969 26.2038C29.7184 25.8631 29.7489 25.5063 29.8838 25.184L32.9461 18.1441L27.4226 14.2848C27.1822 14.0718 27.0134 13.7895 26.9394 13.4765C26.8654 13.1636 26.8898 12.8354 27.0093 12.5369C27.1287 12.2385 27.3374 11.9843 27.6067 11.8094C27.876 11.6345 28.1926 11.5474 28.5133 11.56H34.8732L38.1485 2.9139C38.2909 2.6385 38.506 2.40759 38.7704 2.24642C39.0348 2.08524 39.3384 2 39.6478 2C39.9573 2 40.2609 2.08524 40.5253 2.24642C40.7897 2.40759 41.0048 2.6385 41.1472 2.9139Z" stroke="white" stroke-width="3" stroke-linecap="round" stroke-linejoin="round"/>
                            <path d="M24.6817 28.9457L21.8165 31.0179L24.879 38.3185C25.0142 38.6528 25.0446 39.0228 24.9661 39.3761C24.8875 39.7294 24.704 40.048 24.4414 40.2871C24.1787 40.5261 23.8504 40.6733 23.5027 40.7079C23.1551 40.7425 22.8058 40.6628 22.5042 40.4799L15.1089 36.1604L7.71053 40.4799C7.40895 40.6628 7.05962 40.7425 6.71197 40.7079C6.36433 40.6733 6.03597 40.5261 5.77335 40.2871C5.51074 40.048 5.32717 39.7294 5.24862 39.3761C5.17007 39.0228 5.20052 38.6528 5.33566 38.3185L8.39498 31.0179L2.87164 27.0156C2.63095 26.7948 2.46198 26.502 2.3879 26.1775C2.31382 25.853 2.33826 25.5126 2.45787 25.2031C2.57748 24.8935 2.7864 24.63 3.05597 24.4486C3.32555 24.2672 3.64258 24.1769 3.96358 24.1899H10.3305L13.6095 15.2236C13.752 14.938 13.9674 14.6986 14.2321 14.5314C14.4968 14.3643 14.8007 14.2759 15.1105 14.2759C15.4204 14.2759 15.7242 14.3643 15.989 14.5314C16.2537 14.6986 16.469 14.938 16.6115 15.2236L19.881 24.1899H23.0899" stroke="white" stroke-width="3" stroke-linecap="round" stroke-linejoin="round"/>
                            <path d="M53.6641 28.9457L56.5285 31.0179L53.4668 38.3185C53.3317 38.6528 53.3013 39.0228 53.3798 39.3761C53.4583 39.7294 53.6419 40.048 53.9044 40.2871C54.1669 40.5261 54.4952 40.6733 54.8427 40.7079C55.1903 40.7425 55.5395 40.6628 55.841 40.4799L63.2405 36.1604L70.6369 40.4799C70.9384 40.6628 71.2876 40.7425 71.6352 40.7079C71.9827 40.6733 72.311 40.5261 72.5735 40.2871C72.836 40.048 73.0196 39.7294 73.0981 39.3761C73.1766 39.0228 73.1462 38.6528 73.0111 38.3185L69.9526 31.0179L75.4744 27.0156C75.715 26.7948 75.8839 26.502 75.958 26.1775C76.0321 25.853 76.0076 25.5126 75.8881 25.2031C75.7685 24.8935 75.5596 24.63 75.2901 24.4486C75.0206 24.2672 74.7037 24.1769 74.3828 24.1899H68.0176L64.7395 15.2236C64.5971 14.938 64.3818 14.6986 64.1171 14.5314C63.8525 14.3643 63.5487 14.2759 63.2389 14.2759C62.9292 14.2759 62.6254 14.3643 62.3608 14.5314C62.0961 14.6986 61.8808 14.938 61.7384 15.2236L58.4635 24.1899H55.2554" stroke="white" stroke-width="3" stroke-linecap="round" stroke-linejoin="round"/>
                            <path d="M24.2241 75H54.7658" stroke="white" stroke-width="3" stroke-linecap="round" stroke-linejoin="round"/>
                            <path d="M34.4045 53.9224H36.1013" stroke="white" stroke-width="3" stroke-linecap="round" stroke-linejoin="round"/>
                            <path d="M34.4045 60.4082H36.1013" stroke="white" stroke-width="3" stroke-linecap="round" stroke-linejoin="round"/>
                            <path d="M34.4045 66.8931H36.1013" stroke="white" stroke-width="3" stroke-linecap="round" stroke-linejoin="round"/>
                            <path d="M42.8884 53.9224H44.5852" stroke="white" stroke-width="3" stroke-linecap="round" stroke-linejoin="round"/>
                            <path d="M42.8884 60.4082H44.5852" stroke="white" stroke-width="3" stroke-linecap="round" stroke-linejoin="round"/>
                            <path d="M42.8884 66.8931H44.5852" stroke="white" stroke-width="3" stroke-linecap="round" stroke-linejoin="round"/>
                            <path d="M27.6174 75.0002V49.0586C27.6174 48.1986 27.975 47.3738 28.6114 46.7657C29.2478 46.1576 30.1109 45.8159 31.0109 45.8159H47.9785C48.8785 45.8159 49.7417 46.1576 50.3781 46.7657C51.0145 47.3738 51.3721 48.1986 51.3721 49.0586V75.0002" stroke="white" stroke-width="3" stroke-linecap="round" stroke-linejoin="round"/>
                        </svg>',
            'lines' => ['~600', 'Institutions', 'in 42 U.S. States'],
            'title' => 'National Footprint',
            'popover-def' => [
                'As of 2025, we are serving about 600 correctional institutions nationwide and growing even faster.',
                'The Q1 2026 projections indicate portfolio growth to exceed 800 correctional institutions under contracts.',
            ],
        ],
        [
            'icon' => '<svg width="49" height="49" viewBox="0 0 69 69" fill="none" xmlns="http://www.w3.org/2000/svg">
                            <path d="M57.1782 31.711C59.2422 31.711 61.2213 30.8912 62.6807 29.4319C64.14 27.9725 64.9598 25.9932 64.9598 23.9294C64.9598 21.8656 64.14 19.8864 62.6807 18.4271C61.2213 16.9678 59.2422 16.1479 57.1782 16.1479C55.1144 16.1479 53.1353 16.9678 51.676 18.4271C50.2166 19.8864 49.3969 21.8656 49.3969 23.9294C49.3969 25.9932 50.2166 27.9725 51.676 29.4319C53.1353 30.8912 55.1144 31.711 57.1782 31.711Z" stroke="white" stroke-width="3" stroke-linecap="round" stroke-linejoin="round"/>
                            <path d="M67.0839 44.4441C67.0839 41.8177 66.0405 39.2987 64.1829 37.4412C62.3257 35.5839 59.8067 34.5405 57.18 34.5405C54.5533 34.5405 52.0343 35.5839 50.177 37.4412C48.3198 39.2987 47.2764 41.8177 47.2764 44.4441V52.9331H51.7556L52.9357 67.0813H61.4246L62.6044 52.9331H67.0839V44.4441Z" stroke="white" stroke-width="3" stroke-linecap="round" stroke-linejoin="round"/>
                            <path d="M34.544 14.7333C36.2323 14.7333 37.8517 14.0626 39.0457 12.8686C40.2396 11.6746 40.9106 10.0552 40.9106 8.36666C40.9106 6.67813 40.2396 5.05874 39.0457 3.86476C37.8517 2.67077 36.2323 2 34.544 2C32.8553 2 31.236 2.67077 30.042 3.86476C28.848 5.05874 28.1771 6.67813 28.1771 8.36666C28.1771 10.0552 28.848 11.6746 30.042 12.8686C31.236 14.0626 32.8553 14.7333 34.544 14.7333Z" stroke="white" stroke-width="3" stroke-linecap="round" stroke-linejoin="round"/>
                            <path d="M34.5425 17.5625C32.2912 17.5625 30.1319 18.4569 28.54 20.0488C26.9481 21.6408 26.0537 23.8 26.0537 26.0514V33.1253H30.2982L31.7131 45.8589H37.3721L38.7871 33.1253H43.0314V26.0514C43.0314 23.8 42.1371 21.6408 40.5452 20.0488C38.9533 18.4569 36.7941 17.5625 34.5425 17.5625Z" stroke="white" stroke-width="3" stroke-linecap="round" stroke-linejoin="round"/>
                            <path d="M11.9049 31.711C13.9687 31.711 15.948 30.8912 17.4073 29.4319C18.8666 27.9725 19.6864 25.9932 19.6864 23.9294C19.6864 21.8656 18.8666 19.8864 17.4073 18.4271C15.948 16.9678 13.9687 16.1479 11.9049 16.1479C9.84113 16.1479 7.86189 16.9678 6.40257 18.4271C4.94326 19.8864 4.12341 21.8656 4.12341 23.9294C4.12341 25.9932 4.94326 27.9725 6.40257 29.4319C7.86189 30.8912 9.84113 31.711 11.9049 31.711Z" stroke="white" stroke-width="3" stroke-linecap="round" stroke-linejoin="round"/>
                            <path d="M21.8075 44.4441C21.8075 41.8177 20.764 39.2987 18.9067 37.4412C17.0494 35.5839 14.5303 34.5405 11.9037 34.5405C9.27709 34.5405 6.75804 35.5839 4.90073 37.4412C3.04343 39.2987 2 41.8177 2 44.4441V52.9331H6.4793L7.65926 67.0813H16.1482L17.3281 52.9331H21.8075V44.4441Z" stroke="white" stroke-width="3" stroke-linecap="round" stroke-linejoin="round"/>
                        </svg>',
            'lines' => ['5+ Million', 'Relationships', 'Connected'],
            'title' => 'Relationship Growth',
        ],
        [
            'icon' => '<svg width="55" height="45" viewBox="0 0 75 65" fill="none" xmlns="http://www.w3.org/2000/svg">
                            <path d="M23.2466 1.64062H65.9966C65.9966 1.64062 73.1216 1.64063 73.1216 8.5637V39.7176C73.1216 39.7176 73.1216 46.6406 65.9966 46.6406H23.2466C23.2466 46.6406 16.1216 46.6406 16.1216 39.7176V8.5637C16.1216 8.5637 16.1216 1.64062 23.2466 1.64062Z" stroke="white" stroke-width="3" stroke-linecap="round" stroke-linejoin="round"/>
                            <path d="M73.1216 12.6406L47.8278 25.8541C45.7972 26.9028 43.446 26.9028 41.4153 25.8541L16.1216 12.6406" stroke="white" stroke-width="3" stroke-linecap="round" stroke-linejoin="round"/>
                            <path d="M2.12158 15.6406V55.4099C2.12158 59.3868 5.32783 62.6406 9.24658 62.6406H59.1216" stroke="white" stroke-width="3" stroke-linecap="round" stroke-linejoin="round"/>
                        </svg>',
            'lines' => ['10+ Million', 'Postal & Digital', 'Mailings Processed'],
            'title' => 'Mailing Volume',
        ],
        [
            'icon' => '<svg width="52" height="45" viewBox="0 0 72 65" fill="none" xmlns="http://www.w3.org/2000/svg">
                            <mask id="path-1-inside-1_3455_117" fill="white">
                            <path d="M35.5909 60.1189C35.8637 60.1189 36.1772 60.051 36.5318 59.9155C36.8864 59.78 37.1728 59.6036 37.3909 59.3867L64.9636 31.8899C65.6727 31.1849 66.2045 30.3803 66.5591 29.4762C66.9137 28.5727 67.0909 27.6688 67.0909 26.7647C67.0909 25.8427 66.9137 24.9208 66.5591 23.9987C66.2045 23.0767 65.6727 22.2632 64.9636 21.5582L50.2364 6.91489C49.5273 6.20985 48.7091 5.68107 47.7818 5.32854C46.8545 4.97602 45.9273 4.79975 45 4.79975C44.0907 4.79975 43.1817 4.97602 42.273 5.32854C41.3637 5.68107 40.5545 6.20985 39.8455 6.91489L38.3727 8.37922L45 15.0501C45.709 15.8094 46.3364 16.6906 46.8818 17.694C47.4272 18.6974 47.7 19.7956 47.7 20.9887C47.7 23.0497 46.8954 24.8664 45.2864 26.4393C43.6773 28.0122 41.8364 28.7985 39.7636 28.7985C38.4001 28.7985 37.2682 28.5951 36.3682 28.1884C35.4682 27.7816 34.6448 27.2029 33.8981 26.4523L27.9 20.5006L13.0909 35.2253C12.8182 35.4965 12.6273 35.782 12.5182 36.0819C12.4091 36.3813 12.3545 36.7023 12.3545 37.0451C12.3545 37.7301 12.5864 38.3031 13.05 38.7641C13.5136 39.225 14.0911 39.4556 14.7821 39.4556C15.1274 39.4556 15.4501 39.3742 15.75 39.2115C16.0499 39.0488 16.3091 38.8589 16.5273 38.6421L27.8182 27.4155L31.2545 30.8323L20.0455 41.9775C19.7727 42.2487 19.5819 42.5469 19.4727 42.8723C19.3636 43.1977 19.3091 43.5232 19.3091 43.8486C19.3091 44.4994 19.5545 45.0688 20.0455 45.5569C20.5364 46.0451 21.1091 46.2891 21.7636 46.2891C22.0909 46.2891 22.4046 46.2213 22.7045 46.0857C23.0045 45.9502 23.2637 45.7738 23.4818 45.5569L34.7727 34.3304L38.2091 37.7472L27 48.8924C26.7819 49.1092 26.6045 49.3894 26.4682 49.7327C26.3319 50.0765 26.2636 50.4202 26.2636 50.7635C26.2636 51.4143 26.5091 51.9837 27 52.4718C27.4909 52.9599 28.0636 53.204 28.7182 53.204C29.0455 53.204 29.3454 53.1498 29.6182 53.0413C29.891 52.9328 30.1636 52.7431 30.4364 52.4718L41.7273 41.2453L45.1636 44.6621L33.8727 55.8886C33.5999 56.1598 33.4091 56.4581 33.3 56.7835C33.1909 57.1089 33.1364 57.4071 33.1364 57.6783C33.1364 58.4377 33.3545 59.0341 33.7909 59.4681C34.2273 59.902 34.8272 60.1189 35.5909 60.1189ZM35.5958 65C33.7925 65 32.1819 64.3357 30.7636 63.0069C29.3454 61.6781 28.5001 60.0343 28.2273 58.0753C26.3728 57.8106 24.8182 57.0547 23.5636 55.8073C22.309 54.5598 21.5455 53.0141 21.2727 51.1702C19.4182 50.899 17.8773 50.1261 16.65 48.8517C15.4227 47.5772 14.6728 46.0451 14.4 44.2553C12.3818 43.9841 10.7182 43.1706 9.40909 41.8148C8.1 40.459 7.44545 38.8319 7.44545 36.9337C7.44545 36.0116 7.62873 35.0883 7.99527 34.1636C8.36236 33.239 8.88819 32.4268 9.57273 31.7272L27.9 13.5044L36.9 22.4531C37.3364 22.887 37.809 23.2259 38.3179 23.47C38.8273 23.714 39.3365 23.836 39.8455 23.836C40.5545 23.836 41.2228 23.5241 41.85 22.9005C42.4772 22.2769 42.7909 21.6083 42.7909 20.8952C42.7909 20.5779 42.6955 20.2159 42.5045 19.8091C42.3136 19.4024 42.0001 18.9821 41.5636 18.5482L29.8636 6.91489C29.1546 6.20985 28.3364 5.68107 27.4091 5.32854C26.4818 4.97602 25.5546 4.79975 24.6273 4.79975C23.7179 4.79975 22.8089 4.97602 21.9003 5.32854C20.9909 5.68107 20.1834 6.20606 19.4776 6.9035L7.03636 19.2803C6.27272 20.0397 5.7409 20.8395 5.44091 21.6802C5.14091 22.5209 4.96363 23.47 4.90909 24.5275C4.85455 25.5851 5.0591 26.6155 5.52273 27.6189C5.98636 28.6223 6.54545 29.5307 7.2 30.3442L3.68182 33.8423C2.5909 32.6492 1.70455 31.2119 1.02273 29.5307C0.340904 27.8495 0 26.1411 0 24.4055C0 22.7785 0.313642 21.2193 0.940909 19.7278C1.56818 18.2363 2.45455 16.9212 3.6 15.7822L15.9545 3.49812C17.1545 2.30497 18.5125 1.42365 20.0283 0.854193C21.5447 0.284731 23.0992 0 24.6919 0C26.2852 0 27.8318 0.284731 29.3318 0.854193C30.8319 1.42365 32.1819 2.30497 33.3818 3.49812L34.8545 4.96245L36.3273 3.49812C37.5272 2.30497 38.8852 1.42365 40.401 0.854193C41.9174 0.284731 43.472 0 45.0646 0C46.658 0 48.2045 0.284731 49.7045 0.854193C51.2046 1.42365 52.5546 2.30497 53.7545 3.49812L68.4 18.0601C69.5999 19.2532 70.4999 20.61 71.1 22.1301C71.7001 23.6509 72 25.1966 72 26.7671C72 28.3384 71.7001 29.8696 71.1 31.3611C70.4999 32.8526 69.5999 34.1949 68.4 35.388L40.8273 62.8035C40.1182 63.5085 39.3128 64.0509 38.4112 64.4305C37.5095 64.8101 36.5711 65 35.5958 65Z"/>
                            </mask>
                            <path d="M35.5909 60.1189C35.8637 60.1189 36.1772 60.051 36.5318 59.9155C36.8864 59.78 37.1728 59.6036 37.3909 59.3867L64.9636 31.8899C65.6727 31.1849 66.2045 30.3803 66.5591 29.4762C66.9137 28.5727 67.0909 27.6688 67.0909 26.7647C67.0909 25.8427 66.9137 24.9208 66.5591 23.9987C66.2045 23.0767 65.6727 22.2632 64.9636 21.5582L50.2364 6.91489C49.5273 6.20985 48.7091 5.68107 47.7818 5.32854C46.8545 4.97602 45.9273 4.79975 45 4.79975C44.0907 4.79975 43.1817 4.97602 42.273 5.32854C41.3637 5.68107 40.5545 6.20985 39.8455 6.91489L38.3727 8.37922L45 15.0501C45.709 15.8094 46.3364 16.6906 46.8818 17.694C47.4272 18.6974 47.7 19.7956 47.7 20.9887C47.7 23.0497 46.8954 24.8664 45.2864 26.4393C43.6773 28.0122 41.8364 28.7985 39.7636 28.7985C38.4001 28.7985 37.2682 28.5951 36.3682 28.1884C35.4682 27.7816 34.6448 27.2029 33.8981 26.4523L27.9 20.5006L13.0909 35.2253C12.8182 35.4965 12.6273 35.782 12.5182 36.0819C12.4091 36.3813 12.3545 36.7023 12.3545 37.0451C12.3545 37.7301 12.5864 38.3031 13.05 38.7641C13.5136 39.225 14.0911 39.4556 14.7821 39.4556C15.1274 39.4556 15.4501 39.3742 15.75 39.2115C16.0499 39.0488 16.3091 38.8589 16.5273 38.6421L27.8182 27.4155L31.2545 30.8323L20.0455 41.9775C19.7727 42.2487 19.5819 42.5469 19.4727 42.8723C19.3636 43.1977 19.3091 43.5232 19.3091 43.8486C19.3091 44.4994 19.5545 45.0688 20.0455 45.5569C20.5364 46.0451 21.1091 46.2891 21.7636 46.2891C22.0909 46.2891 22.4046 46.2213 22.7045 46.0857C23.0045 45.9502 23.2637 45.7738 23.4818 45.5569L34.7727 34.3304L38.2091 37.7472L27 48.8924C26.7819 49.1092 26.6045 49.3894 26.4682 49.7327C26.3319 50.0765 26.2636 50.4202 26.2636 50.7635C26.2636 51.4143 26.5091 51.9837 27 52.4718C27.4909 52.9599 28.0636 53.204 28.7182 53.204C29.0455 53.204 29.3454 53.1498 29.6182 53.0413C29.891 52.9328 30.1636 52.7431 30.4364 52.4718L41.7273 41.2453L45.1636 44.6621L33.8727 55.8886C33.5999 56.1598 33.4091 56.4581 33.3 56.7835C33.1909 57.1089 33.1364 57.4071 33.1364 57.6783C33.1364 58.4377 33.3545 59.0341 33.7909 59.4681C34.2273 59.902 34.8272 60.1189 35.5909 60.1189ZM35.5958 65C33.7925 65 32.1819 64.3357 30.7636 63.0069C29.3454 61.6781 28.5001 60.0343 28.2273 58.0753C26.3728 57.8106 24.8182 57.0547 23.5636 55.8073C22.309 54.5598 21.5455 53.0141 21.2727 51.1702C19.4182 50.899 17.8773 50.1261 16.65 48.8517C15.4227 47.5772 14.6728 46.0451 14.4 44.2553C12.3818 43.9841 10.7182 43.1706 9.40909 41.8148C8.1 40.459 7.44545 38.8319 7.44545 36.9337C7.44545 36.0116 7.62873 35.0883 7.99527 34.1636C8.36236 33.239 8.88819 32.4268 9.57273 31.7272L27.9 13.5044L36.9 22.4531C37.3364 22.887 37.809 23.2259 38.3179 23.47C38.8273 23.714 39.3365 23.836 39.8455 23.836C40.5545 23.836 41.2228 23.5241 41.85 22.9005C42.4772 22.2769 42.7909 21.6083 42.7909 20.8952C42.7909 20.5779 42.6955 20.2159 42.5045 19.8091C42.3136 19.4024 42.0001 18.9821 41.5636 18.5482L29.8636 6.91489C29.1546 6.20985 28.3364 5.68107 27.4091 5.32854C26.4818 4.97602 25.5546 4.79975 24.6273 4.79975C23.7179 4.79975 22.8089 4.97602 21.9003 5.32854C20.9909 5.68107 20.1834 6.20606 19.4776 6.9035L7.03636 19.2803C6.27272 20.0397 5.7409 20.8395 5.44091 21.6802C5.14091 22.5209 4.96363 23.47 4.90909 24.5275C4.85455 25.5851 5.0591 26.6155 5.52273 27.6189C5.98636 28.6223 6.54545 29.5307 7.2 30.3442L3.68182 33.8423C2.5909 32.6492 1.70455 31.2119 1.02273 29.5307C0.340904 27.8495 0 26.1411 0 24.4055C0 22.7785 0.313642 21.2193 0.940909 19.7278C1.56818 18.2363 2.45455 16.9212 3.6 15.7822L15.9545 3.49812C17.1545 2.30497 18.5125 1.42365 20.0283 0.854193C21.5447 0.284731 23.0992 0 24.6919 0C26.2852 0 27.8318 0.284731 29.3318 0.854193C30.8319 1.42365 32.1819 2.30497 33.3818 3.49812L34.8545 4.96245L36.3273 3.49812C37.5272 2.30497 38.8852 1.42365 40.401 0.854193C41.9174 0.284731 43.472 0 45.0646 0C46.658 0 48.2045 0.284731 49.7045 0.854193C51.2046 1.42365 52.5546 2.30497 53.7545 3.49812L68.4 18.0601C69.5999 19.2532 70.4999 20.61 71.1 22.1301C71.7001 23.6509 72 25.1966 72 26.7671C72 28.3384 71.7001 29.8696 71.1 31.3611C70.4999 32.8526 69.5999 34.1949 68.4 35.388L40.8273 62.8035C40.1182 63.5085 39.3128 64.0509 38.4112 64.4305C37.5095 64.8101 36.5711 65 35.5958 65Z" fill="white" stroke="black" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" mask="url(#path-1-inside-1_3455_117)"/>
                        </svg>',
            'lines' => ['10+', 'Partnerships', 'Nationwide'],
            'title' => 'Partnership Growth',
        ],
        [
            'icon' => '<svg width="54" height="41" viewBox="0 0 74 61" fill="none" xmlns="http://www.w3.org/2000/svg">
                            <path d="M22.125 1.64062H64.875C64.875 1.64062 72 1.64063 72 8.5637V39.7176C72 39.7176 72 46.6406 64.875 46.6406H22.125C22.125 46.6406 15 46.6406 15 39.7176V8.5637C15 8.5637 15 1.64062 22.125 1.64062Z" stroke="white" stroke-width="3" stroke-linecap="round" stroke-linejoin="round"/>
                            <path d="M72 12.6406L46.7062 25.8541C44.6756 26.9028 42.3244 26.9028 40.2938 25.8541L15 12.6406" stroke="white" stroke-width="3" stroke-linecap="round" stroke-linejoin="round"/>
                            <circle cx="17" cy="44" r="15.5" fill="black" stroke="white" stroke-width="3"/>
                            <path d="M9 44L14.3333 49L25 39" stroke="white" stroke-width="3"/>
                        </svg>',
            'lines' => ['<1 per 10,000', 'Mail Processing', 'Error Rate'],
            'title' => 'Error Reduction',
        ],
        [
            'icon' => '<svg width="53" height="49" viewBox="0 0 73 69" fill="none" xmlns="http://www.w3.org/2000/svg">
                            <path d="M8 9H44C44 9 50 9 50 14.8462V41.1538C50 41.1538 50 47 44 47H8C8 47 2 47 2 41.1538V14.8462C2 14.8462 2 9 8 9Z" stroke="white" stroke-width="3" stroke-linecap="round" stroke-linejoin="round"/>
                            <path d="M10 25H30" stroke="white" stroke-width="3" stroke-linecap="round" stroke-linejoin="round"/>
                            <path d="M10 21H30" stroke="white" stroke-width="3" stroke-linecap="round" stroke-linejoin="round"/>
                            <path d="M10 17H30" stroke="white" stroke-width="3" stroke-linecap="round" stroke-linejoin="round"/>
                            <path d="M40.0009 48.8704C41.2752 43.0959 46.2434 39 51.9732 39C58.7551 39 64.2531 44.6831 64.2531 51.6939V53.4184C64.2531 56.3892 65.2084 59.2756 66.969 61.6236L71 67H36L40.0009 48.8704Z" fill="black" stroke="white" stroke-width="3" stroke-linecap="round" stroke-linejoin="round"/>
                            <path d="M54 39L67 2" stroke="white" stroke-width="3" stroke-linecap="round" stroke-linejoin="round"/>
                        </svg>',
            'lines' => ['100%', 'Contraband', 'Elimination'],
            'title' => 'Contraband Reduction',
        ],
    ];
@endphp

<style>
    .banner-block-wrapper,
    .banner-block-mobile-wrapper {
        position: relative;
        min-height: 80vh;
        background: no-repeat bottom / cover url('{{ getStorageUrl('images/corporate-images/corporat-banner-img.png') }}');
        overflow: hidden;

    }

    .banner-block-wrapper {
        border-radius: 0 0 0 150px;
    }

    .hero-text-1 h1 {
        color: #fff;
        text-shadow: 4px 4px 4px rgba(104, 0, 0, 0.5) !important;
        font-size: 40px !important;
    }

    .hero-icon {
        cursor: pointer;
        background-color: #000;
        transition: background-color 0.3s ease;
        width: 70px;
        height: 70px;
    }

    .text-dark {
        color: #000 !important;
    }

    .hero-icon:hover,
    .hero-icon.bg-txb-green {
        background-color: #0BB783;
    }

    .review-ribbon {
        bottom: -6%;
        left: 20px;
        border-radius: 0 0 30px 10px !important;
    }

    .banner-block-mobile-wrapper .review-ribbon {
        bottom: -3.5%;
    }

    .rounded-bottom-right-border {
        border-radius: 6px 6px 18px 6px !important;
    }

    .rounded-top-left-border {
        border-radius: 50px 0 0 0 !important;
    }

    .banner-block-mobile-wrapper .rounded-top-left-border {
        border-radius: 50px 6px 6px 6px !important;
    }

    /* Popover Styling */
    .popover {
        top: 15px !important;
        max-width: 350px;
        background: #000;
        border-radius: 10px 10px 10px 40px;
        border-color: #000;
        color: #fff;
    }

    .popover-body {
        background: #000;
        border-radius: inherit;
        color: #fff;
    }

    .bs-popover-bottom>.arrow::after,
    .bs-popover-auto[x-placement^="bottom"]>.arrow::after,
    .bs-popover-top>.arrow::before,
    .bs-popover-auto[x-placement^="top"]>.arrow::before,
    .bs-popover-top>.arrow::after,
    .bs-popover-auto[x-placement^="top"]>.arrow::after {
        border-bottom-color: #000;
        border-top-color: #000;
    }



    /* Responsive styles */
    @media (max-width: 1440px) {
        .review-ribbon {
            bottom: -7.7%;
        }

        .result-head-1 h4 {
            font-size: 1.25rem;
        }
    }

    @media (max-width: 1025px) {
        .banner-block-wrapper {
            min-height: 100vh !important;
        }

        .result-head-1 .result-container {
            width: 70%;
            clip-path: polygon(100% 0, 100% 100%, 70.4% 100%, 119.3% 95%, 89% 102%, 51% 100%, 0 100%, 0% 70%, 0% 35%, 0 0);
            border-radius: 40px 10px 10px 10px !important;
        }

        .result-head-1 h4 {
            font-size: 1.35rem;
        }

        .result-head-1 .result-col {
            width: 63% !important;
            max-width: 63.333333% !important;
            flex: 0 0 63.333333% !important;
        }

        .review-ribbon {
            bottom: -9.3%;
        }
    }

    @media (min-width: 1024px) {
        .result-head-1 .result-container {
            clip-path: polygon(61% 0%, 63% 24.3%, 65.4% 47.3%, 70.3% 88%, 72% 100%, 51% 100%, 0 100%, 0% 70%, 0% 35%, 0 0);
        }
    }

    @media (max-width: 768px) {
        .hero-text-1 h1 {
            font-size: 35px !important;
        }

        .review-ribbon {
            bottom: -11.6%;
            left: 6%;
        }
    }


    {!! $ResultHeadStyle !!}
</style>

<!-- Desktop -->
<div class="banner-block-wrapper pt-10 pb-20 mb-8 flex-column justify-content-center d-md-flex d-none"
    @if (isset($bgFuture)) style="{{ $bgFuture }}" @endif>
    <div class="container">
        @if (!isset($bgFuture))
            <div class="row ribbon ribbon-top">
                <div class="col-12">
                    <div class="mt-48">
                        <div class="hero-text-1 pt-20">
                            <h1 class="text-white font-weight-bolder display-4">{{ $heading1 }}</h1>
                            @if (!empty($heading2))
                                <h1 class="text-white font-weight-bolder display-4">{{ $heading2 }}</h1>
                            @endif
                        </div>

                        <div class="row py-10 result-head-1">
                            <div class="col-md-5 result-col">
                                <div
                                    class="bg-txb-dark text-white gutter-t px-3 pl-10 py-4 rounded-top-left-border result-container">
                                    {!! $Guide !!}
                                </div>
                            </div>
                        </div>

                        <div class="row py-10">

                            @foreach ($stats as $stat)
                                @php
                                    // Always start with title
                                    $popoverContent = "
                                        <div>
                                            <h4 class='font-weight-boldest mb-4'>
                                                {$stat['title']}
                                                <span class='close-popover bg-txb-orange float-right px-2 py-1 rounded cursor-pointer'>
                                                    <i class='fa fa-times text-dark'></i>
                                                </span>
                                            </h4>
                                    ";

                                    // Add <p> lines only if present
                                    if (!empty($stat['popover-def'])) {
                                        foreach ($stat['popover-def'] as $line) {
                                            $popoverContent .= "<p>{$line}</p>";
                                        }
                                    }

                                    $popoverContent .= '</div>';
                                @endphp
                                <div class="col-md-2 text-center text-white">
                                    <h2
                                        class="hero-icon mb-3 d-inline-flex align-items-center justify-content-center rounded-bottom-right-border">
                                        <a data-toggle="popover" data-trigger="click" data-placement="bottom"
                                            data-html="true"
                                            data-content="{{ sprintf($popoverContent, $stat['title']) }}">
                                            {!! $stat['icon'] !!}
                                        </a>
                                    </h2>
                                    @foreach ($stat['lines'] as $line)
                                        <p class="mb-0 font-weight-bolder">{!! $line !!}</p>
                                    @endforeach
                                </div>
                            @endforeach
                        </div>
                    </div>
                </div>

                <div class="ribbon-target bg-txb-dark px-8 text-white py-2 review-ribbon">
                    4.9
                    <span class="reviews mx-2">
                        @for ($i = 0; $i < 5; $i++)
                            <i class="fa fa-star text-warning"></i>
                        @endfor
                    </span>
                    (1,432)
                </div>
            </div>
        @else
            <div class="row">
                <div class="col-md-4">
                    <div class="card rounded bg-txb-orange p-6 border-0">
                        <h1 class="font-weight-boldest text-dark">
                            {{ $heading1 }}
                        </h1>
                        <h1 class="font-weight-boldest text-white mb-0">
                            {{ $heading2 }}
                        </h1>

                    </div>
                </div>
            </div>
        @endif
    </div>
</div>

<!-- Mobile -->
<div class="banner-block-mobile-wrapper pt-10 pb-20 mb-8 d-flex flex-column justify-content-center text-center d-md-none"
    @if (isset($bgFuture)) style="{{ $bgFuture }}" @endif>
    <div class="container">
        @if (!isset($bgFuture))
            <div class="row ribbon ribbon-top">
                <div class="col-12">
                    <div class="mt-48 gutter-b">
                        <h1 class="text-white font-weight-bolder display-4">{{ $heading1 }}</h1>
                        @if (!empty($heading2))
                            <h1 class="text-white font-weight-bolder display-4">{{ $heading2 }}</h1>
                        @endif

                        <div class="row py-5">
                            <div class="col-md-5">
                                <div class="bg-txb-dark text-white pl-md-10 py-4 rounded-top-left-border">
                                    {!! $Guide !!}
                                </div>
                            </div>
                        </div>

                        <div class="row py-10 feature-list-mobile">
                            @foreach ($stats as $stat)
                                <div class="col-md-2 col-6 text-center text-dark mb-6">
                                    <h2
                                        class="hero-icon mb-3 d-inline-flex align-items-center justify-content-center rounded-bottom-right-border">
                                        <a data-toggle="popover" data-trigger="click" data-placement="bottom"
                                            data-html="true"
                                            data-content="{{ sprintf($popoverContent, $stat['title']) }}">
                                            {!! $stat['icon'] !!}
                                        </a>
                                    </h2>
                                    @foreach ($stat['lines'] as $line)
                                        <p class="mb-0 font-weight-bolder">{!! $line !!}</p>
                                    @endforeach
                                </div>
                            @endforeach
                        </div>
                    </div>
                </div>

                <div class="ribbon-target bg-txb-dark px-8 text-white py-2 review-ribbon">
                    4.9
                    <span class="reviews mx-2">
                        @for ($i = 0; $i < 5; $i++)
                            <i class="fa fa-star text-warning"></i>
                        @endfor
                    </span>
                    (1,432)
                </div>
            </div>
        @else
            <div class="row">
                <div class="col-md-4">
                    <div class="card rounded bg-txb-orange p-6 border-0">
                        <h1 class="font-weight-boldest text-dark">
                            {{ $heading1 }}
                        </h1>
                        <h1 class="font-weight-boldest text-white mb-0">
                            {{ $heading2 }}
                        </h1>

                    </div>
                </div>
            </div>
        @endif
    </div>
</div>

<div class="container">
    @include('system-banner', ['key' => 'system_banner'])
    @include('corporate::partials.cms-banner', ['key' => 'corporate_portal_banner'])
</div>

@push('scripts')
    <script>
        (function() {
            const popovers = $('[data-toggle="popover"]');

            popovers.popover({
                    html: true,
                    sanitize: false
                })
                .on('show.bs.popover', function() {
                    popovers.not(this).popover('hide');
                })
                .on('shown.bs.popover', function() {
                    const $trigger = $(this);
                    $trigger.closest('.hero-icon').addClass('bg-txb-green');

                    $('.popover .close-popover').off('click').on('click', function() {
                        $trigger.popover('hide');
                    });
                })
                .on('hidden.bs.popover', function() {
                    $(this).closest('.hero-icon').removeClass('bg-txb-green');
                });

            $(document).on('click', function(e) {
                if (!$(e.target).closest('.popover, [data-toggle="popover"]').length) {
                    popovers.popover('hide');
                }
            });
        })();
    </script>
@endpush
