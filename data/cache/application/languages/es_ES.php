<?php
return [
  'ActionHistoryRecord' => [
    'fields' => [
      'user' => 'Usuario',
      'action' => 'Acción',
      'createdAt' => 'Fecha',
      'userType' => 'Tipo de usuario',
      'target' => 'Entidad objetivo',
      'targetType' => 'Tipo de objetivo',
      'authToken' => 'Token de autenticación',
      'ipAddress' => 'Dirección IP',
      'authLogRecord' => 'Entrada del registro de autenticación'
    ],
    'links' => [
      'authToken' => 'Token de autenticación',
      'authLogRecord' => 'Entrada del registro de autenticación',
      'user' => 'Usuario',
      'target' => 'Objetivo'
    ],
    'presetFilters' => [
      'onlyMy' => 'Solo míos'
    ],
    'options' => [
      'action' => [
        'read' => 'Leer',
        'update' => 'Guardar',
        'delete' => 'Eliminar',
        'create' => 'Crear'
      ]
    ]
  ],
  'AddressCountry' => [
    'labels' => [
      'Create AddressCountry' => 'Create Address Country',
      'Populate' => 'Populate'
    ],
    'fields' => [
      'code' => 'Code',
      'isPreferred' => 'Is Preferred'
    ],
    'tooltips' => [
      'code' => 'ISO 3166-1 alpha-2 code.',
      'isPreferred' => 'Preferred counties appear first in the picklist.'
    ],
    'messages' => [
      'confirmPopulateDefaults' => 'All existing countries will be deleted, the default country list will be created. It won\'t be possible to revert the operation.

Are you sure?'
    ],
    'strings' => [
      'populateDefaults' => 'Populate with default country list'
    ]
  ],
  'Admin' => [
    'labels' => [
      'Enabled' => 'Activado',
      'Disabled' => 'Desactivado',
      'System' => 'Sistema',
      'Users' => 'Usuarios',
      'Email' => 'Correos',
      'Messaging' => 'Messaging',
      'Data' => 'Datos',
      'Misc' => 'Misc',
      'Setup' => 'Setup',
      'Customization' => 'Personalizaciones',
      'Available Fields' => 'Campos disponibles',
      'Layout' => 'Diseño',
      'Entity Manager' => 'Entidades',
      'Add Panel' => 'Añadir Panel',
      'Add Field' => 'Añadir Campo',
      'Settings' => 'Ajustes',
      'Scheduled Jobs' => 'Tareas programadas',
      'Upgrade' => 'Actualizar',
      'Clear Cache' => 'Limpiar caché',
      'Rebuild' => 'Reconstruir',
      'Teams' => 'Equipos',
      'Roles' => 'Roles',
      'Portal' => 'Portales',
      'Portals' => 'Portales',
      'Portal Roles' => 'Roles del portal',
      'Portal Users' => 'Usuarios del portal',
      'API Users' => 'Usuarios de API',
      'Outbound Emails' => 'Salientes',
      'Group Email Accounts' => 'Grupales',
      'Personal Email Accounts' => 'Personales',
      'Inbound Emails' => 'Entrantes',
      'Email Templates' => 'Plantillas',
      'Import' => 'Importar',
      'Layout Manager' => 'Diseño',
      'User Interface' => 'Interfaz de usuario',
      'Auth Tokens' => 'Tokens',
      'Auth Log' => 'Registros de autenticación',
      'App Log' => 'App Log',
      'Authentication' => 'Autenticación',
      'Currency' => 'Moneda',
      'Integrations' => 'Integración',
      'Extensions' => 'Extensiones',
      'Webhooks' => 'Webhooks',
      'Dashboard Templates' => 'Plantilla de escritorio',
      'Upload' => 'Subir',
      'Installing...' => 'Instalando...',
      'Upgrading...' => 'Actualizando',
      'Upgraded successfully' => 'Actualización exitosa',
      'Installed successfully' => 'Instalado de forma exitosa',
      'Ready for upgrade' => 'Listo para actualizar',
      'Run Upgrade' => 'Ejecutar actualización',
      'Install' => 'Instalar',
      'Ready for installation' => 'Listo para instalación',
      'Uninstalling...' => 'Desinstalando',
      'Uninstalled' => 'Desinstalado',
      'Create Entity' => 'Crear entidad',
      'Edit Entity' => 'Editar Entidad',
      'Create Link' => 'Crear enlace',
      'Edit Link' => 'Editar Enlace',
      'Notifications' => 'Notificaciones',
      'Jobs' => 'Trabajos',
      'Job Settings' => 'Job Settings',
      'Reset to Default' => 'Aplicar a valores por defecto',
      'Email Filters' => 'Filtros',
      'Action History' => 'Histórico',
      'Label Manager' => 'Etiquetas',
      'Template Manager' => 'Gestor de plantillas',
      'Lead Capture' => 'Captura de Posible cliente',
      'Attachments' => 'Adjuntos',
      'System Requirements' => 'Requerimientos del sistema',
      'PDF Templates' => 'Plantillas PDF',
      'PHP Settings' => 'Configuraciones PHP',
      'Database Settings' => 'Configuraciones de la Base de Datos',
      'Permissions' => 'Permisos',
      'Email Addresses' => 'Correos electrónicos',
      'Phone Numbers' => 'Números de teléfono',
      'Layout Sets' => 'Conjuntos de diseño',
      'Working Time Calendars' => 'Working Time Calendars',
      'Group Email Folders' => 'Group Email Folders',
      'Authentication Providers' => 'Authentication Providers',
      'Address Countries' => 'Address Countries',
      'Success' => 'Éxito',
      'Fail' => 'Falló',
      'Configuration Instructions' => 'Configuration Instructions',
      'Formula Sandbox' => 'Formula Sandbox',
      'is recommended' => 'es recomendado',
      'extension is missing' => 'no se encuentra la extensión'
    ],
    'layouts' => [
      'list' => 'Lista',
      'detail' => 'Detalle',
      'listSmall' => 'Lista (pequeña)',
      'detailSmall' => 'Detalle (Pequeño)',
      'detailPortal' => 'Detalle (portal)',
      'detailSmallPortal' => 'Detalle (pequeño, portal)',
      'listSmallPortal' => 'Lusta (pequeña, portal)',
      'listPortal' => 'Lista (portal)',
      'relationshipsPortal' => 'Paneles de relaciones (Portal)',
      'filters' => 'Filtros de Búsqueda',
      'massUpdate' => 'Actualización masiva',
      'relationships' => 'Paneles de relaciones',
      'defaultSidePanel' => 'Campos del panel lateral',
      'bottomPanelsDetail' => 'Paneles inferiores',
      'bottomPanelsEdit' => 'Paneles inferiores (editar)',
      'bottomPanelsDetailSmall' => 'Paneles inferiores (detalle pequeño)',
      'bottomPanelsEditSmall' => 'Paneles inferiores (Editar pequeño)',
      'sidePanelsDetail' => 'Paneles laterales (detalle)',
      'sidePanelsEdit' => 'Paneles laterales (editar)',
      'sidePanelsDetailSmall' => 'Paneles laterales (detalle pequeño)',
      'sidePanelsEditSmall' => 'Paneles laterales (editar pequeño)',
      'kanban' => 'Kanban',
      'detailConvert' => 'Convertir posible cliente',
      'listForAccount' => 'Listado (por Cuentas)',
      'listForContact' => 'Lista (para contacto)'
    ],
    'fieldTypes' => [
      'address' => 'Dirección',
      'array' => 'Lista ordenable',
      'foreign' => 'Clave foránea',
      'duration' => 'Duración',
      'password' => 'Contraseña',
      'personName' => 'Nombre',
      'autoincrement' => 'Incremental',
      'bool' => 'SI / NO',
      'currency' => 'Moneda',
      'currencyConverted' => 'Moneda (convertido)',
      'date' => 'Fecha',
      'datetime' => 'Fecha y hora',
      'datetimeOptional' => 'Fecha / Fecha-Hora',
      'email' => 'Correo electrónico',
      'enum' => 'Lista',
      'enumInt' => 'Lista de enteros',
      'enumFloat' => 'Lista de decimales',
      'float' => 'Decimal',
      'int' => 'Entero',
      'link' => 'Enlace',
      'linkMultiple' => 'Enlace múltiple',
      'linkParent' => 'Enlace Padre',
      'linkOne' => 'Enlace uno',
      'phone' => 'Teléfono',
      'text' => 'Área de texto simple',
      'url' => 'Url',
      'urlMultiple' => 'Url Multiple',
      'varchar' => 'Texto',
      'file' => 'Archivo',
      'image' => 'Imagen',
      'multiEnum' => 'Lista múltiple',
      'attachmentMultiple' => 'Adjuntos múltiples',
      'rangeInt' => 'Rango de enteros',
      'rangeFloat' => 'Rango de decimales',
      'rangeCurrency' => 'Rango de moneda',
      'wysiwyg' => 'Área de texto con editor',
      'map' => 'Mapa',
      'number' => 'Número',
      'colorpicker' => 'Selector de color',
      'checklist' => 'Lista de verificación',
      'barcode' => 'Código de barras',
      'jsonArray' => 'Array JSON',
      'jsonObject' => 'Objeto JSON'
    ],
    'fields' => [
      'type' => 'Tipo',
      'name' => 'Nombre',
      'label' => 'Etiqueta',
      'tooltipText' => 'Texto de la ayuda',
      'required' => 'Requerido',
      'default' => 'Por defecto',
      'maxLength' => 'Longitud máxima',
      'options' => 'Ajustes',
      'optionsReference' => 'Options Reference',
      'after' => 'Después (campo)',
      'before' => 'Antes (campo)',
      'link' => 'Enlace',
      'field' => 'Campo',
      'min' => 'Mínimo',
      'max' => 'Máximo',
      'translation' => 'Traducción',
      'previewSize' => 'Tamaño de vista previa',
      'listPreviewSize' => 'Vista previa del tamaño en la vista de lista',
      'noEmptyString' => 'No están permitidos los valores de cadenas vacías',
      'defaultType' => 'Tipo por defecto',
      'seeMoreDisabled' => 'Desactivar cortar texto',
      'cutHeight' => 'Altura de corte (px)',
      'entityList' => 'Lista de entidades',
      'isSorted' => '¿Se debe ordenar?',
      'audited' => 'Auditada',
      'trim' => 'Recortar',
      'height' => 'Altura (px)',
      'minHeight' => 'Altura mínima (px)',
      'provider' => 'Proveedor',
      'typeList' => 'Tipo de lista',
      'rows' => 'Número de filas del área de texto',
      'lengthOfCut' => 'Longitud del corte',
      'sourceList' => 'Lista de tomas de contacto',
      'prefix' => 'Prefijo',
      'nextNumber' => 'Siguiente Número',
      'padLength' => 'Longitud del relleno',
      'disableFormatting' => 'Desactivar formateo',
      'dynamicLogicVisible' => 'Condiciones para hacer el campo visible',
      'dynamicLogicReadOnly' => 'Condiciones para hacer el campo solo lectura',
      'dynamicLogicRequired' => 'Condiciones para hacer el campo obligatorio',
      'dynamicLogicOptions' => 'Opciones condicionales',
      'dynamicLogicInvalid' => 'Conditions making field invalid',
      'probabilityMap' => 'Probabilidades de la etapa (%)',
      'notActualOptions' => 'Opciones no reales',
      'activeOptions' => 'Active Options',
      'readOnly' => 'Solo lectura',
      'readOnlyAfterCreate' => 'Read-only After Create',
      'maxFileSize' => 'Tamaño máximo de archivo (MB)',
      'isPersonalData' => '¿Es un dato personal?',
      'useIframe' => 'Usar iframe',
      'useNumericFormat' => 'Usar formato numérico',
      'strip' => 'Banda',
      'minuteStep' => 'Paso de minutos',
      'inlineEditDisabled' => 'Desactivar edición en línea',
      'allowCustomOptions' => 'Permitir opciones personalizadas',
      'displayAsLabel' => 'Mostrar como etiqueta',
      'displayAsList' => 'Mostrar como lista',
      'labelType' => 'Label Type',
      'maxCount' => 'Cantidad máxima de items',
      'accept' => 'Aceptar',
      'viewMap' => 'Botón Ver mapa',
      'codeType' => 'Tipo de código',
      'lastChar' => 'Último personaje',
      'onlyDefaultCurrency' => 'Única moneda predeterminada',
      'decimal' => 'Decimal',
      'displayRawText' => 'Mostrar texto sin formato (sin markdown)',
      'conversionDisabled' => 'Disable Conversion',
      'decimalPlaces' => 'Decimal Places',
      'pattern' => 'Pattern',
      'globalRestrictions' => 'Global Restrictions',
      'copyToClipboard' => 'Copy to clipboard button',
      'createButton' => 'Create Button',
      'autocompleteOnEmpty' => 'Autocomplete on empty input',
      'relateOnImport' => 'Relate on Import',
      'aclScope' => 'ACL Scope',
      'onlyAdmin' => 'Only for Admin'
    ],
    'strings' => [
      'rebuildRequired' => 'Se requiere reconstrucción'
    ],
    'messages' => [
      'cacheIsDisabled' => 'Cache is disabled, the application will run slow. Enable cache in the [settings](#Admin/settings).',
      'formulaFunctions' => 'Se pueden encontrar más funciones en [documentación] ({documentationUrl}).',
      'rebuildRequired' => 'Necesita ejecutar la reconstrucción desde CLI.',
      'upgradeVersion' => 'EspoCRM se actualizará a la versión **{version}**. Tenga paciencia ya que esto puede llevar un tiempo.',
      'upgradeDone' => 'EspoCRM se ha actualizado a la versión **{version}**.',
      'upgradeBackup' => 'Recomendamos hacer una copia de seguridad de los archivos y datos de EspoCRM antes de actualizar.',
      'thousandSeparatorEqualsDecimalMark' => 'El símbolo de separador de miles no puede ser el mismo que el de punto decimal.',
      'userHasNoEmailAddress' => 'El usuario no tiene dirección de correo electrónico.',
      'selectEntityType' => 'Seleccione el tipo de entidad en el menú de la izquierda.',
      'selectUpgradePackage' => 'Seleccione el paquete para actualizar',
      'downloadUpgradePackage' => 'Descargue los paquetes de actualización [aquí]({url}).',
      'selectLayout' => 'Seleccione el diseño necesario en el menú de la izquierda y edítelo.',
      'selectExtensionPackage' => 'Seleccione el paquete de la extensión',
      'extensionInstalled' => 'La extensión {name} {version} ha sido instalada',
      'installExtension' => 'La extensión {name} {version} está lista para ser instalada.',
      'cronIsDisabled' => 'Cron is disabled, the application is not fully functional. Enable cron in the [settings](#Admin/settings).',
      'cronIsNotConfigured' => 'Los trabajos programados no se están ejecutando. Por lo tanto, los correos electrónicos entrantes, las notificaciones y los recordatorios no funcionan. Siga las [instrucciones](https://www.espocrm.com/documentation/administration/server-configuration/#user-content-setup-a-crontab) para configurar el trabajo cron.',
      'newVersionIsAvailable' => 'La nueva versión de EspoCRM {latestVersion} está disponible. Siga las [instrucciones](https://www.espocrm.com/documentation/administration/upgrading/) para actualizar su instancia.',
      'newExtensionVersionIsAvailable' => 'La nueva versión {latestVersion} de {extensionName} está disponible.',
      'uninstallConfirmation' => '¿Seguro que quieres desinstalar la extensión?',
      'upgradeInfo' => 'Consulte la [documentación]({url}) sobre cómo actualizar su instancia de EspoCRM.',
      'upgradeRecommendation' => 'No se recomienda esta forma de actualización. Es mejor actualizar desde CLI.'
    ],
    'descriptions' => [
      'settings' => 'Ajustes generales del sistema.',
      'scheduledJob' => 'Trabajos que se ejecutan en segundo plano (CRON).',
      'jobs' => 'Los trabajos que ejecutan tareas en segundo plano.',
      'upgrade' => 'Actualiza EspoCRM.',
      'clearCache' => 'Limpia toda la memoria caché del sistema.',
      'rebuild' => 'Reconstruir el sistema y limpia la caché.',
      'users' => 'Gestión de usuarios.',
      'teams' => 'Gestión de equipos.',
      'roles' => 'Gestión de roles.',
      'portals' => 'Gestión de portales.',
      'portalRoles' => 'Roles para el portal.',
      'portalUsers' => 'Usuarios del portal.',
      'outboundEmails' => 'Ajustes para los correos del sistema y de envíos masivos.',
      'groupEmailAccounts' => 'Ajustes de cuentas de correo grupales. Ejemplo: casilla de soporte.',
      'personalEmailAccounts' => 'Ajustes de cuentas de correo personales de los usuarios.',
      'emailTemplates' => 'Plantillas para de correos salientes.',
      'import' => 'Importar datos desde CSV.',
      'layoutManager' => 'Personalizar diseños (listas, detalles, editar, buscar, actualización masiva).',
      'entityManager' => 'Crear y editar entidades personalizadas. Administrar campos y relaciones.',
      'userInterface' => 'Configurar interfaz de usuario: Logo, tema, menu, etc.',
      'authTokens' => 'Sesiones de usuarios activas. Direcciones IP y última fecha de acceso.',
      'authentication' => 'Ajustes de autenticación.',
      'currency' => 'Ajustes de moneda y tipos de cambio.',
      'extensions' => 'Instalar o desinstalar extensiones.',
      'integrations' => 'Integración con los servicios de terceros.',
      'notifications' => 'Ajustes de notificaciones del sistema y por correo electrónico.',
      'inboundEmails' => 'Ajustes para los correos entrantes.',
      'emailFilters' => 'Filtros para los correos entrantes.',
      'groupEmailFolders' => 'Email folders shared for teams.',
      'actionHistory' => 'Registro de las acciones del usuario.',
      'labelManager' => 'Personaliza las etiquetas de las aplicaciones.',
      'templateManager' => 'Personalice las plantillas de mensajes.',
      'authLog' => 'Historial de acceso.',
      'appLog' => 'Application log.',
      'leadCapture' => 'Puntos de acceso al API para Web-to-Lead.',
      'attachments' => 'Todos los archivos adjuntos almacenados en el sistema.',
      'systemRequirements' => 'Requerimientos del sistema para EspoCRM.',
      'apiUsers' => 'Usuarios separados para propósitos de integraciones.',
      'webhooks' => 'Administrar webhooks.',
      'authenticationProviders' => 'Additional authentication providers for portals.',
      'emailAddresses' => 'Todas las direcciones de correo electrónico almacenadas en el sistema.',
      'phoneNumbers' => 'Todos los números de teléfono almacenados en el sistema.',
      'dashboardTemplates' => 'Implemente paneles para los usuarios.',
      'layoutSets' => 'Colecciones de diseños que se pueden asignar a equipos y portales.',
      'workingTimeCalendars' => 'Working schedule.',
      'jobsSettings' => 'Job processing settings. Jobs execute tasks in the background.',
      'sms' => 'SMS settings.',
      'pdfTemplates' => 'Plantillas para impresión en PDF.',
      'formulaSandbox' => 'Write and test formula scripts.',
      'addressCountries' => 'Countries available for address fields.'
    ],
    'keywords' => [
      'settings' => 'sistema',
      'userInterface' => 'interfaz de usuario, tema, pestañas, logotipo, tablero',
      'authentication' => 'contraseña',
      'scheduledJob' => 'cron, trabajos',
      'integrations' => 'google, mapas, mapas de google',
      'authLog' => 'registro, historia',
      'authTokens' => 'historial, acceso, registro',
      'entityManager' => 'campos, relaciones, relaciones',
      'templateManager' => 'notificaciones',
      'jobs' => 'cron',
      'labelManager' => 'language,translation'
    ],
    'options' => [
      'previewSize' => [
        '' => 'Defecto',
        'x-small' => 'Muy Pequeño',
        'small' => 'Pequeño',
        'medium' => 'Mediano',
        'large' => 'Grande'
      ],
      'labelType' => [
        'state' => 'State',
        'regular' => 'Regular'
      ]
    ],
    'logicalOperators' => [
      'and' => 'Y',
      'or' => 'O',
      'not' => 'NO'
    ],
    'systemRequirements' => [
      'requiredPhpVersion' => 'Versión de PHP',
      'requiredMysqlVersion' => 'Versión de MySQL',
      'requiredMariadbVersion' => 'Version de MariaDB',
      'requiredPostgresqlVersion' => 'PostgreSQL version',
      'host' => 'Nombre de host',
      'dbname' => 'Nombre de la Base de Datos',
      'user' => 'Nombre de usuario',
      'writable' => 'Escribible',
      'readable' => 'Legible'
    ],
    'templates' => [
      'twoFactorCode' => '2FA Code',
      'accessInfo' => 'Información de acceso',
      'accessInfoPortal' => 'Información de acceso para portales',
      'assignment' => 'Asignación',
      'mention' => 'Mencionar',
      'noteEmailReceived' => 'Nota sobre el correo electrónico recibido',
      'notePost' => 'Nota sobre la publicación',
      'notePostNoParent' => 'Nota sobre la publicación (sin padre)',
      'noteStatus' => 'Nota sobre la actualización de estado',
      'passwordChangeLink' => 'Enlace de cambio de contraseña',
      'invitation' => 'Invitación',
      'cancellation' => 'Cancellation',
      'reminder' => 'Recordatorio'
    ]
  ],
  'ApiUser' => [
    'labels' => [
      'Create ApiUser' => 'Crear usuarios de API'
    ]
  ],
  'AppLogRecord' => [
    'fields' => [
      'message' => 'Message',
      'code' => 'Code',
      'level' => 'Level',
      'exceptionClass' => 'Exception Class',
      'file' => 'File',
      'line' => 'Line',
      'requestMethod' => 'Request Method',
      'requestResourcePath' => 'Request Resource Path'
    ],
    'presetFilters' => [
      'errors' => 'Errors'
    ]
  ],
  'Attachment' => [
    'fields' => [
      'role' => 'Rol',
      'related' => 'Relacionado',
      'file' => 'Archivo',
      'type' => 'Tipo',
      'field' => 'Campo',
      'sourceId' => 'Origen ID',
      'storage' => 'Almacenamiento',
      'size' => 'Tamaño (bytes)',
      'isBeingUploaded' => 'Is Being Uploaded'
    ],
    'options' => [
      'role' => [
        'Attachment' => 'Adjunto',
        'Inline Attachment' => 'Adjunto en linea',
        'Import File' => 'Importar archivos',
        'Export File' => 'Exportar archivo',
        'Mail Merge' => 'Unificación de correo',
        'Mass Pdf' => 'Pdf masivo'
      ]
    ],
    'insertFromSourceLabels' => [
      'Document' => 'Insertar documento'
    ],
    'presetFilters' => [
      'orphan' => 'Huérfano'
    ]
  ],
  'AuthLogRecord' => [
    'fields' => [
      'username' => 'Nombre de usuario',
      'ipAddress' => 'Dirección IP',
      'requestTime' => 'Tiempo de la solicitud',
      'createdAt' => 'Solicitado en',
      'isDenied' => 'Es denegado',
      'denialReason' => 'Motivo de denegación',
      'portal' => 'Portal',
      'user' => 'Usuario',
      'authToken' => 'Token de autenticación creado',
      'requestUrl' => 'URL de la solicitud',
      'requestMethod' => 'Método de solicitud',
      'authTokenIsActive' => 'Token de autenticación está activo',
      'authenticationMethod' => 'Método de autenticación'
    ],
    'links' => [
      'authToken' => 'Token de autenticación creado',
      'user' => 'Usuario',
      'portal' => 'Portal',
      'actionHistoryRecords' => 'Historial de acciones'
    ],
    'presetFilters' => [
      'denied' => 'Denegado',
      'accepted' => 'Aceptada'
    ],
    'options' => [
      'denialReason' => [
        'CREDENTIALS' => 'Credenciales no válidas',
        'WRONG_CODE' => 'Wrong code',
        'INACTIVE_USER' => 'Usuario inactivo',
        'IS_PORTAL_USER' => 'Usuario del portal',
        'IS_NOT_PORTAL_USER' => 'No es un usuario del portal',
        'USER_IS_NOT_IN_PORTAL' => 'El usuario no está relacionado con el portal',
        'IS_SYSTEM_USER' => 'Is system user',
        'FORBIDDEN' => 'Forbidden'
      ]
    ]
  ],
  'AuthToken' => [
    'fields' => [
      'user' => 'Usuario',
      'ipAddress' => 'Dirección IP',
      'lastAccess' => 'Fecha del último acceso',
      'createdAt' => 'Fecha de acceso',
      'isActive' => 'Está activo',
      'portal' => 'Portal'
    ],
    'links' => [
      'actionHistoryRecords' => 'Histórico'
    ],
    'presetFilters' => [
      'active' => 'Activo',
      'inactive' => 'Inactivo'
    ],
    'labels' => [
      'Set Inactive' => 'Establecer Inactivo'
    ],
    'massActions' => [
      'setInactive' => 'Establecer Inactivo'
    ]
  ],
  'AuthenticationProvider' => [
    'fields' => [
      'method' => 'Method'
    ],
    'labels' => [
      'Create AuthenticationProvider' => 'Create Provider'
    ]
  ],
  'Currency' => [
    'names' => [
      'AED' => 'Dírham de los Emiratos Árabes Unidos',
      'AFN' => 'Afgano afgano',
      'ALL' => 'Lek albanés',
      'AMD' => 'Dram armenio',
      'ANG' => 'Florín de las Antillas Neerlandesas',
      'AOA' => 'Kwanza angoleño',
      'ARS' => 'Peso argentino',
      'AUD' => 'Dólar australiano',
      'AWG' => 'Florín de Aruba',
      'AZN' => 'Manat azerbaiyano',
      'BAM' => 'Marco convertible de Bosnia-Herzegovina',
      'BBD' => 'Dólar de Barbados',
      'BDT' => 'Taka de Bangladesh',
      'BGN' => 'Lev búlgaro',
      'BHD' => 'Dinar bahreiní',
      'BIF' => 'Franco burundés',
      'BMD' => 'Dólar de las Bermudas',
      'BND' => 'Dólar de Brunei',
      'BOB' => 'Boliviano de Bolivia',
      'BOV' => 'Mvdol boliviano',
      'BRL' => 'Real brasileño',
      'BSD' => 'Dólar de las Bahamas',
      'BTN' => 'Ngultrum butanés',
      'BWP' => 'Pula de Botswana',
      'BYN' => 'Rublo bielorruso',
      'BZD' => 'Dólar beliceño',
      'CAD' => 'Dolar canadiense',
      'CDF' => 'Franco congoleño',
      'CHE' => 'WIR Euro',
      'CHF' => 'Franco suizo',
      'CHW' => 'Franco WIR',
      'CLF' => 'Unidad de Cuenta Chilena (UF)',
      'CLP' => 'Peso chileno',
      'CNH' => 'Yuan chino (en alta mar)',
      'CNY' => 'Yuan chino',
      'COP' => 'Peso colombiano',
      'COU' => 'Unidad de valor real colombiano',
      'CRC' => 'Colón costarricense',
      'CUC' => 'Peso convertible cubano',
      'CUP' => 'Peso cubano',
      'CVE' => 'Escudo caboverdiano',
      'CZK' => 'Corona checa',
      'DJF' => 'Franco de Yibuti',
      'DKK' => 'Corona danesa',
      'DOP' => 'Peso dominicano',
      'DZD' => 'Dinar argelino',
      'EGP' => 'Libra egipcia',
      'ERN' => 'Eritrean Nakfa',
      'ETB' => 'Birr etíope',
      'EUR' => 'Euro',
      'FJD' => 'Dólar fiyiano',
      'FKP' => 'Libra de las Islas Malvinas',
      'GBP' => 'Libra británica',
      'GEL' => 'Lari georgiano',
      'GHS' => 'Cedi de Ghana',
      'GIP' => 'Libra gibraltareña',
      'GMD' => 'Dalasi de Gambia',
      'GNF' => 'Franco guineano',
      'GTQ' => 'Quetzal guatemalteco',
      'GYD' => 'Dólar de Guyana',
      'HKD' => 'Dolar de Hong Kong',
      'HNL' => 'Lempira hondureña',
      'HRK' => 'Kuna croata',
      'HTG' => 'Gourde haitiano',
      'HUF' => 'Florín húngaro',
      'IDR' => 'Rupia indonesia',
      'ILS' => 'Nuevo shekel israelí',
      'INR' => 'Rupia india',
      'IQD' => 'Dinar iraquí',
      'IRR' => 'Rial iraní',
      'ISK' => 'Corona islandesa',
      'JMD' => 'Dólar jamaiquino',
      'JOD' => 'Dinar jordano',
      'JPY' => 'Yen japonés',
      'KES' => 'Chelín keniano',
      'KGS' => 'Som kirguís',
      'KHR' => 'Riel camboyano',
      'KMF' => 'Franco comorano',
      'KPW' => 'Won norcoreano',
      'KRW' => 'Won surcoreano',
      'KWD' => 'Dinar kuwaití',
      'KYD' => 'Dólar de las Islas Caimán',
      'KZT' => 'Tenge kazajo',
      'LAK' => 'Kip de Laos',
      'LBP' => 'Libra libanesa',
      'LKR' => 'Rupia de Sri Lanka',
      'LRD' => 'Dólar liberiano',
      'LSL' => 'Loti de Lesoto',
      'LYD' => 'Dinar libio',
      'MAD' => 'Dirham marroquí',
      'MDL' => 'Leu moldavo',
      'MGA' => 'Ariary malgache',
      'MKD' => 'Denar macedonio',
      'MMK' => 'Kyat de Myanmar',
      'MNT' => 'Tugrik mongol',
      'MOP' => 'Pataca de Macao',
      'MRO' => 'Ouguiya mauritano',
      'MUR' => 'Rupia de Mauricio',
      'MWK' => 'Kwacha malauí',
      'MXN' => 'Peso mexicano',
      'MXV' => 'Unidad Mexicana de Inversiones',
      'MYR' => 'Ringgit malayo',
      'MZN' => 'Metical mozambiqueño',
      'NAD' => 'Dólar de Namibia',
      'NGN' => 'Naira nigeriana',
      'NIO' => 'Córdoba nicaragüense',
      'NOK' => 'Corona noruega',
      'NPR' => 'Rupia nepalí',
      'NZD' => 'Dolar de Nueva Zelanda',
      'OMR' => 'Rial omaní',
      'PAB' => 'Balboa panameño',
      'PEN' => 'Sol peruano',
      'PGK' => 'Kina de Papúa Nueva Guinea',
      'PHP' => 'Piso filipino',
      'PKR' => 'Rupia pakistaní',
      'PLN' => 'Zloty polaco',
      'PYG' => 'Guaraní paraguayo',
      'QAR' => 'Rial de Qatar',
      'RON' => 'Leu rumano',
      'RSD' => 'Dinar serbio',
      'RUB' => 'Rublo ruso',
      'RWF' => 'Franco ruandés',
      'SAR' => 'Riyal saudí',
      'SBD' => 'Dólar de las Islas Salomón',
      'SCR' => 'Rupia de Seychelles',
      'SDG' => 'Libra sudanesa',
      'SEK' => 'Corona sueca',
      'SGD' => 'Dolar de Singapur',
      'SHP' => 'Libra de Santa Elena',
      'SLL' => 'Sierra Leona Leona',
      'SOS' => 'Chelín somalí',
      'SRD' => 'Dólar surinamés',
      'SSP' => 'Libra sursudanesa',
      'STN' => 'Santo Tomé y Príncipe Dobra (2018)',
      'SYP' => 'Libra siria',
      'SZL' => 'Swazi Lilangeni',
      'SVC' => 'Colón salvadoreño',
      'THB' => 'Baht tailandés',
      'TJS' => 'Tayikistán Somoni',
      'TND' => 'Dinar tunecino',
      'TOP' => 'Tongan Paʻanga',
      'TRY' => 'Lira turca',
      'TTD' => 'Dólar de Trinidad y Tobago',
      'TWD' => 'Nuevo dólar taiwanés',
      'TZS' => 'Chelín de Tanzania',
      'UAH' => 'Grivna ucraniana',
      'UGX' => 'Chelín ugandés',
      'USD' => 'Dólar estadounidense',
      'USN' => 'Dólar estadounidense (día siguiente)',
      'UYI' => 'Peso uruguayo (unidades indexadas)',
      'UYU' => 'Peso uruguayo',
      'UZS' => 'Som uzbeko',
      'VEF' => 'Bolívar venezolano',
      'VND' => 'Dong vietnamita',
      'VUV' => 'Vanuatu Vatu',
      'WST' => 'Tala de Samoa',
      'XAF' => 'Franco CFA de África Central',
      'XCD' => 'Dólar del Caribe Oriental',
      'XOF' => 'Franco CFA de África Occidental',
      'XPF' => 'Franco CFP',
      'YER' => 'Rial yemení',
      'ZAR' => 'Rand sudafricano',
      'ZMW' => 'Kwacha de Zambia',
      'ZWL' => 'Dólar de Zimbabwe'
    ]
  ],
  'DashboardTemplate' => [
    'fields' => [
      'layout' => 'Diseño',
      'append' => 'Agregar (no elimina las pestañas del usuario)'
    ],
    'links' => [],
    'labels' => [
      'Create DashboardTemplate' => 'Crear plantilla',
      'Deploy to Users' => 'Implementar a los usuarios',
      'Deploy to Team' => 'Implementar en equipo'
    ]
  ],
  'DashletOptions' => [
    'fields' => [
      'title' => 'Título',
      'dateFrom' => 'Fecha desde',
      'dateTo' => 'Fecha hasta',
      'autorefreshInterval' => 'Actualizar cada:',
      'displayRecords' => 'Mostrar Registros',
      'isDoubleHeight' => 'Altitud 2x',
      'mode' => 'Modo',
      'enabledScopeList' => 'Qué mostrar',
      'users' => 'Usuarios',
      'entityType' => 'Tipo de entidad',
      'primaryFilter' => 'Filtro principal',
      'boolFilterList' => 'Filtros adicionales',
      'sortBy' => 'Ordenar (campo)',
      'sortDirection' => 'Ordenar (dirección)',
      'expandedLayout' => 'Diseño',
      'skipOwn' => 'No mostrar registros propios',
      'url' => 'URL',
      'dateFilter' => 'Filtro de fecha',
      'text' => 'Text',
      'folder' => 'Folder',
      'team' => 'Equipo',
      'futureDays' => 'Próximos X días',
      'useLastStage' => 'Agrupar por última etapa alcanzada'
    ],
    'options' => [
      'mode' => [
        'agendaWeek' => 'Semana (orden del día)',
        'basicWeek' => 'Semana',
        'month' => 'Mes',
        'basicDay' => 'Día',
        'agendaDay' => 'Día (agenda)',
        'timeline' => 'Línea de tiempo'
      ],
      'sortDirection' => [
        'asc' => 'Ascending',
        'desc' => 'Descending'
      ]
    ],
    'messages' => [
      'selectEntityType' => 'Seleccione el tipo de entidad en las opciones de la caja.'
    ],
    'tooltips' => [
      'skipOwn' => 'Las acciones realizadas por su cuenta de usuario no se mostrarán.'
    ]
  ],
  'DynamicLogic' => [
    'labels' => [
      'Field' => 'Campo'
    ],
    'options' => [
      'operators' => [
        'equals' => 'Es igual',
        'notEquals' => 'No es igual',
        'greaterThan' => 'Es mayor que',
        'lessThan' => 'Es menor que',
        'greaterThanOrEquals' => 'Es mayor o igual que',
        'lessThanOrEquals' => 'Es menor o igual que',
        'in' => 'Está en',
        'notIn' => 'No está en',
        'inPast' => 'Es antes de hoy',
        'inFuture' => 'Es después de hoy',
        'isToday' => 'Es hoy',
        'isTrue' => 'Es verdadero',
        'isFalse' => 'Es falso',
        'isEmpty' => 'Está vacío',
        'isNotEmpty' => 'No está vacío',
        'contains' => 'Contiene',
        'notContains' => 'No Contiene',
        'has' => 'Contiene',
        'notHas' => 'No Contiene',
        'startsWith' => 'Starts With',
        'endsWith' => 'Ends With',
        'matches' => 'Matches (reg exp)'
      ]
    ]
  ],
  'Email' => [
    'fields' => [
      'name' => 'Asunto',
      'parent' => 'Padre',
      'status' => 'Estado',
      'dateSent' => 'Fecha de envío',
      'from' => 'De',
      'to' => 'Para',
      'cc' => 'CC',
      'bcc' => 'CCO',
      'replyTo' => 'Responder a',
      'replyToString' => 'Responder a (string)',
      'personStringData' => 'Datos de cadena de personas',
      'isHtml' => 'Es HTML',
      'body' => 'Cuerpo',
      'bodyPlain' => 'Cuerpo (plano)',
      'subject' => 'Asunto',
      'attachments' => 'Adjuntos',
      'selectTemplate' => 'Seleccione una plantilla',
      'fromEmailAddress' => 'De dirección (enlace)',
      'emailAddress' => 'Dirección de correo electrónico',
      'deliveryDate' => 'Fecha de entrega',
      'account' => 'Cuenta',
      'users' => 'Usuarios',
      'replied' => 'Es una respuesta a:',
      'replies' => 'Respondiste en:',
      'isRead' => 'Es leído',
      'isNotRead' => 'No leído',
      'isImportant' => 'Es importante',
      'isReplied' => 'Tiene respuesta',
      'isNotReplied' => 'No se respondieron',
      'isUsers' => 'Es del usuario',
      'isUsersSent' => 'Is User\'s Sent',
      'inTrash' => 'En papelera',
      'inArchive' => 'In Archive',
      'folder' => 'Carpeta',
      'inboundEmails' => 'Cuentas grupales',
      'emailAccounts' => 'Cuentas personales',
      'hasAttachment' => 'Tiene adjunto',
      'assignedUsers' => 'Usuarios asignados',
      'sentBy' => 'Enviado por',
      'toEmailAddresses' => 'A dirección de correo electrónico',
      'ccEmailAddresses' => 'Correos electrónicos CC',
      'bccEmailAddresses' => 'Correos electrónicos BBC',
      'replyToEmailAddresses' => 'Responder a la dirección de correo electrónico',
      'messageId' => 'ID del mensaje',
      'messageIdInternal' => 'ID del mensaje (interno)',
      'folderId' => 'ID de carpeta',
      'folderString' => 'Folder',
      'fromName' => 'De Nombre',
      'fromString' => 'De cadena',
      'fromAddress' => 'De (email)',
      'replyToName' => 'Responder a nombre',
      'replyToAddress' => 'Responder a la dirección',
      'isSystem' => '¿Es sistema?',
      'icsContents' => 'ICS Contents',
      'icsEventData' => 'ICS Event Data',
      'icsEventUid' => 'ICS Event UID',
      'createdEvent' => 'Created Event',
      'event' => 'Event',
      'icsEventDateStart' => 'ICS Event Date Start',
      'groupFolder' => 'Group Folder',
      'tasks' => 'Tasks'
    ],
    'links' => [
      'replied' => 'Es una respuesta a:',
      'replies' => 'Respondiste en:',
      'inboundEmails' => 'Cuentas grupales',
      'emailAccounts' => 'Cuentas personales',
      'assignedUsers' => 'Usuarios asignados',
      'sentBy' => 'Enviado por',
      'attachments' => 'Adjuntos',
      'fromEmailAddress' => 'De correo electrónico',
      'toEmailAddresses' => 'A dirección de correo electrónico',
      'ccEmailAddresses' => 'Correos electrónicos CC',
      'bccEmailAddresses' => 'Correos electrónicos BBC',
      'replyToEmailAddresses' => 'Responder a la dirección de correo electrónico',
      'createdEvent' => 'Created Event',
      'groupFolder' => 'Group Folder'
    ],
    'options' => [
      'status' => [
        'Draft' => 'Borrador',
        'Sending' => 'Enviando',
        'Sent' => 'Enviado',
        'Archived' => 'Archivado',
        'Received' => 'Recibido',
        'Failed' => 'Falló'
      ]
    ],
    'labels' => [
      'Create Email' => 'Nuevo correo archivado',
      'Archive Email' => 'Nuevo correo archivado',
      'Import EML' => 'Import EML',
      'Compose' => 'Nuevo',
      'Reply' => 'Responder',
      'Reply to All' => 'Responder a todos',
      'Forward' => 'Reenviar',
      'Insert Field' => 'Insertar campo',
      'Original message' => 'Mensaje original',
      'Forwarded message' => 'Mensaje reenviado',
      'Email Accounts' => 'Ir a cuentas de correo personales',
      'Inbound Emails' => 'Ir a cuentas de correo grupales',
      'Email Templates' => 'Plantillas de correo',
      'Send Test Email' => 'Enviar correo electrónico de prueba',
      'Send' => 'Enviar',
      'Email Address' => 'Correo electrónico',
      'Mark Read' => 'Marcar como leído',
      'Sending...' => 'Enviando...',
      'Save Draft' => 'Guardar borrador',
      'Mark all as read' => 'Marcar todos como leídos',
      'Show Plain Text' => 'Ver en texto plano',
      'Mark as Important' => 'Marcar como importante',
      'Unmark Importance' => 'Marcar como No importante',
      'Move to Trash' => 'Mover a la papelera',
      'Retrieve from Trash' => 'Recuperar de la papelera',
      'Move to Folder' => 'Mover a la carpeta',
      'Moved to Archive' => 'Moved to Archive',
      'Filters' => 'Filtros',
      'Folders' => 'Ir a carpetas de correo',
      'Group Folders' => 'Group Folders',
      'No Subject' => 'Sin asunto',
      'View Users' => 'Ver usuarios',
      'Event' => 'Event',
      'View Attachments' => 'View Attachments',
      'Moved to Trash' => 'Moved to Trash',
      'Retrieved from Trash' => 'Retrieved from Trash',
      'Create Lead' => 'Crear posible cliente',
      'Create Contact' => 'Crear contacto',
      'Add to Contact' => 'Agregar a contacto',
      'Add to Lead' => 'Agregar a posible cliente',
      'Create Task' => 'Crear tarea',
      'Create Case' => 'Crear ticket'
    ],
    'strings' => [
      'sendingFailed' => 'Error al enviar el correo electrónico'
    ],
    'messages' => [
      'alreadyImported' => 'The [email]({link}) already exists in the system.',
      'invalidCredentials' => 'Invalid credentials.',
      'unknownError' => 'Unknown error.',
      'recipientAddressRejected' => 'Recipient address rejected.',
      'noSmtpSetup' => 'SMTP no está configurado: {link}',
      'testEmailSent' => 'El correo de prueba ha sido enviado.',
      'emailSent' => 'El correo electrónico ha sido enviada',
      'savedAsDraft' => 'Guardado como borrador',
      'sendConfirm' => '¿Enviar el correo electrónico?',
      'removeSelectedRecordsConfirmation' => '¿Está seguro de que desea eliminar los correos electrónicos seleccionados?

También se eliminarán para otros usuarios.',
      'removeRecordConfirmation' => '¿Estás seguro de que deseas eliminar el correo electrónico?

También se eliminará para otros usuarios.',
      'confirmInsertTemplate' => 'El cuerpo del correo electrónico se perderá. ¿Seguro que quieres insertar la plantilla?'
    ],
    'presetFilters' => [
      'sent' => 'Enviados',
      'archived' => 'Archivado',
      'inbox' => 'Bandeja de entrada',
      'drafts' => 'Borradores',
      'trash' => 'Papelera',
      'archive' => 'Archive',
      'important' => 'Importante'
    ],
    'actions' => [
      'moveToArchive' => 'Archive'
    ],
    'massActions' => [
      'markAsRead' => 'Marcar como leído',
      'markAsNotRead' => 'Marcar como No leído',
      'markAsImportant' => 'Marcar como importante',
      'markAsNotImportant' => 'Marcar como No importante',
      'moveToTrash' => 'Mover a la papelera',
      'moveToFolder' => 'Mover a la carpeta',
      'moveToArchive' => 'Archive',
      'retrieveFromTrash' => 'Recuperar de la papelera'
    ],
    'otherFields' => [
      'file' => 'File'
    ]
  ],
  'EmailAccount' => [
    'fields' => [
      'name' => 'Nombre de la cuenta',
      'status' => 'Estado',
      'host' => 'Servidor',
      'username' => 'Nombre de usuario',
      'password' => 'Contraseña',
      'port' => 'Puerto',
      'monitoredFolders' => 'Carpetas sincronizadas',
      'security' => 'Seguridad',
      'fetchSince' => 'Traer correos desde',
      'emailAddress' => 'Correo electrónico',
      'sentFolder' => 'Carpeta de enviados',
      'storeSentEmails' => 'Almacenar correos enviados',
      'keepFetchedEmailsUnread' => 'Mantener los correos que se han obtenido sin leer',
      'emailFolder' => 'Poner en la carpeta',
      'connectedAt' => 'Connected At',
      'useImap' => 'Obtener correos electrónicos',
      'useSmtp' => 'Usar SMTP',
      'smtpHost' => 'Servidor SMTP',
      'smtpPort' => 'Puerto SMTP',
      'smtpAuth' => 'Autentificación SMTP',
      'smtpSecurity' => 'Seguridad SMTP',
      'smtpAuthMechanism' => 'Mecanismo de autenticación SMTP',
      'smtpUsername' => 'Usuario SMTP',
      'smtpPassword' => 'Contraseña SMTP'
    ],
    'links' => [
      'filters' => 'Filtros',
      'emails' => 'Correos'
    ],
    'options' => [
      'status' => [
        'Active' => 'Activo',
        'Inactive' => 'Inactivo'
      ],
      'smtpAuthMechanism' => [
        'plain' => 'PLAIN',
        'login' => 'Entrar',
        'crammd5' => 'RAM-MD5'
      ]
    ],
    'labels' => [
      'Create EmailAccount' => 'Crear cuenta pesonal',
      'IMAP' => 'IMAP',
      'Main' => 'Principal',
      'Test Connection' => 'Probar conexión',
      'Send Test Email' => 'Enviar correo electrónico de prueba',
      'SMTP' => 'SMTP'
    ],
    'presetFilters' => [
      'active' => 'Active'
    ],
    'messages' => [
      'couldNotConnectToImap' => 'No se pudo conectar con el servidor IMAP',
      'connectionIsOk' => 'Conexión correcta',
      'imapNotConnected' => 'Could not connect to [IMAP account](#EmailAccount/view/{id}).'
    ],
    'tooltips' => [
      'useSmtp' => 'La capacidad de enviar correos electrónicos.',
      'emailAddress' => 'El registro de usuario (usuario asignado) debe tener la misma dirección de correo electrónico para poder utilizar esta cuenta de correo electrónico para enviar.',
      'monitoredFolders' => 'Las carpetas deben estar separadas por comas.

Puede agregar una carpeta \'Enviados\' para sincronizar los correos electrónicos enviados desde un cliente externo.',
      'storeSentEmails' => 'Los correos electrónicos enviados se almacenarán en el servidor IMAP. El campo Dirección de correo electrónico debe coincidir con la dirección desde donde se enviarán los correos electrónicos.'
    ]
  ],
  'EmailAddress' => [
    'labels' => [
      'Primary' => 'Principal',
      'Opted Out' => 'Se dieron de baja',
      'Invalid' => 'Inválido'
    ],
    'fields' => [
      'optOut' => 'Opted Out',
      'invalid' => 'Inválido'
    ],
    'presetFilters' => [
      'orphan' => 'Huérfano'
    ]
  ],
  'EmailFilter' => [
    'fields' => [
      'from' => 'De',
      'to' => 'Para',
      'subject' => 'Asunto',
      'bodyContains' => 'Contenido del cuerpo',
      'bodyContainsAll' => 'Body Contains All',
      'action' => 'Acción',
      'isGlobal' => 'Es global',
      'emailFolder' => 'Carpeta',
      'groupEmailFolder' => 'Group Email Folder',
      'markAsRead' => 'Mark as Read'
    ],
    'links' => [
      'emailFolder' => 'Folder',
      'groupEmailFolder' => 'Group Email Folder'
    ],
    'labels' => [
      'Create EmailFilter' => 'Crear un filtro de email',
      'Emails' => 'Correos'
    ],
    'options' => [
      'action' => [
        'None' => 'None',
        'Skip' => 'Ignorar',
        'Move to Folder' => 'Poner en la carpeta',
        'Move to Group Folder' => 'Put in Group Folder'
      ]
    ],
    'tooltips' => [
      'name' => 'Dé al filtro un nombre descriptivo.',
      'subject' => 'Utilice un comodín *:

 * `texto *` - comienza con texto,
 * `* texto *` - contiene texto,
 * `* texto` - termina con texto.',
      'bodyContains' => 'Filtra los correos que en el cuerpo contengan cualquiera de estas palabras o frases.',
      'bodyContainsAll' => 'An email body contains all specified words or phrases.',
      'from' => 'Filtra los correos enviados desde esta dirección. Dejar en blanco si no es necesario. Puede usar el comodín *.',
      'to' => 'Filtra los correos enviados a esta dirección. Dejar en blanco si no es necesario. Puede usar el comodín *.',
      'isGlobal' => 'Aplica este filtro a todos los correos entrantes del sistema.'
    ]
  ],
  'EmailFolder' => [
    'fields' => [
      'skipNotifications' => 'Omitir notificaciones'
    ],
    'labels' => [
      'Create EmailFolder' => 'Crear carpeta',
      'Manage Folders' => 'Administrar carpetas',
      'Emails' => 'Correos'
    ]
  ],
  'EmailTemplate' => [
    'fields' => [
      'name' => 'Nombre',
      'status' => 'Estado',
      'isHtml' => 'Es HTML',
      'body' => 'Cuerpo',
      'subject' => 'Asunto',
      'attachments' => 'Adjuntos',
      'oneOff' => 'Único',
      'category' => 'Categoría',
      'insertField' => 'Marcadores de posición'
    ],
    'links' => [],
    'labels' => [
      'Create EmailTemplate' => 'Crear plantilla de correo',
      'Info' => 'Información',
      'Available placeholders' => 'Placeholders disponibles'
    ],
    'messages' => [
      'infoText' => 'Marcadores de posición disponibles:

{optOutUrl} & # 8211; URL para un enlace para darse de baja;

{optOutLink} & # 8211; un enlace para darse de baja.'
    ],
    'tooltips' => [
      'oneOff' => 'Marque la casilla si usted va a utilizar esta plantilla solo una vez. Por ejemplo para correo masivo.'
    ],
    'presetFilters' => [
      'actual' => 'Actuales'
    ],
    'placeholderTexts' => [
      'today' => 'El día de hoy',
      'now' => 'Fecha y hora actual',
      'currentYear' => 'Año actual',
      'optOutUrl' => 'URL for an unsubscribe link',
      'optOutLink' => 'un enlace para darse de baja'
    ]
  ],
  'EmailTemplateCategory' => [
    'labels' => [
      'Create EmailTemplateCategory' => 'Crear categoría',
      'Manage Categories' => 'Administrar categorías',
      'EmailTemplates' => 'Plantillas de correo electrónico'
    ],
    'fields' => [
      'order' => 'Orden',
      'childList' => 'Lista hija'
    ],
    'links' => [
      'emailTemplates' => 'Plantillas de correo electrónico'
    ]
  ],
  'EntityManager' => [
    'labels' => [
      'Fields' => 'Campos',
      'Relationships' => 'Relaciones',
      'Layouts' => 'Diseños',
      'Schedule' => 'Programar',
      'Log' => 'Registros',
      'Formula' => 'Fórmula'
    ],
    'fields' => [
      'name' => 'Nombre',
      'type' => 'Tipo',
      'labelSingular' => 'Etiqueta en singular',
      'labelPlural' => 'Etiqueta en plural',
      'stream' => 'Historia',
      'label' => 'Etiqueta',
      'linkType' => 'Tipo de enlace',
      'entity' => 'Entity',
      'entityForeign' => 'Entidad foránea',
      'linkForeign' => 'Enlace Foráneo',
      'link' => 'Enlace',
      'labelForeign' => 'Etiqueta Foránea',
      'sortBy' => 'Orden por defecto (campo)',
      'sortDirection' => 'Orden por defecto (dirección)',
      'relationName' => 'Nombre de la Tabla Intermedia',
      'linkMultipleField' => 'Enlaza múltiples campos',
      'linkMultipleFieldForeign' => 'Enlaza múltiples campos foráneos',
      'disabled' => 'Desactivado',
      'textFilterFields' => 'Los campos de filtro de texto',
      'audited' => 'Auditado',
      'auditedForeign' => 'Foráneo auditado',
      'statusField' => 'Campo estado',
      'beforeSaveCustomScript' => 'Antes de guardar la secuencia de comandos personalizada',
      'beforeSaveApiScript' => 'API Before Save Script',
      'color' => 'Color',
      'kanbanViewMode' => 'Vista Kanban',
      'kanbanStatusIgnoreList' => 'Grupos ignorados en la vista Kanban',
      'iconClass' => 'Ícono',
      'countDisabled' => 'Deshabilitar recuento de registros',
      'fullTextSearch' => 'Búsqueda de texto completo',
      'parentEntityTypeList' => 'Tipos de entidad principal',
      'foreignLinkEntityTypeList' => 'Enlaces extranjeros',
      'optimisticConcurrencyControl' => 'Optimistic concurrency control',
      'updateDuplicateCheck' => 'Duplicate check on update',
      'duplicateCheckFieldList' => 'Duplicate check fields',
      'stars' => 'Stars',
      'layout' => 'Layout',
      'selectFilter' => 'Select Filter',
      'author' => 'Author',
      'module' => 'Module',
      'version' => 'Version',
      'primaryFilters' => 'Primary Filters',
      'activityStatusList' => 'Activity Statuses',
      'historyStatusList' => 'History Statuses',
      'completedStatusList' => 'Completed Statuses',
      'canceledStatusList' => 'Canceled Statuses'
    ],
    'options' => [
      'type' => [
        '' => 'Ninguno',
        'Base' => 'Base',
        'Person' => 'Persona',
        'CategoryTree' => 'Árbol de categorías',
        'Event' => 'Evento',
        'BasePlus' => 'Base Plus',
        'Company' => 'Empresa'
      ],
      'linkType' => [
        'manyToMany' => 'Mucho-a-Muchos',
        'oneToMany' => 'Uno-a-Muchos',
        'manyToOne' => 'Muchos-a-uno',
        'oneToOneRight' => 'Uno a uno a la derecha',
        'oneToOneLeft' => 'Uno a uno a la izquierda',
        'parentToChildren' => 'Padres-a-Hijos',
        'childrenToParent' => 'Hijos-a-Padres'
      ],
      'sortDirection' => [
        'asc' => 'Ascendente',
        'desc' => 'Descendente'
      ],
      'module' => [
        'Custom' => 'Custom'
      ]
    ],
    'messages' => [
      'urlHashCopiedToClipboard' => 'A URL fragment for the *{name}* filter is copied to the clipboard. You can add it to the navbar.',
      'confirmRemoveLink' => 'Are you sure you want to remove the *{link}* relationship?',
      'nameIsAlreadyUsed' => 'Name \'{name}\' is already used.',
      'nameIsNotAllowed' => 'Name \'{name}\' is not allowed.',
      'nameIsTooLong' => 'Name is too long.',
      'confirmRemove' => '¿Está seguro de que desea eliminar el tipo de entidad del sistema?',
      'entityCreated' => 'La entidad ha sido creada',
      'linkAlreadyExists' => 'Conflicto de nombres en el enlace.',
      'linkConflict' => 'Conflicto de nombres: un enlace o campo con el mismo nombre ya existe.',
      'beforeSaveCustomScript' => 'A script called every time before an entity is saved. Use for setting calculated fields.',
      'beforeSaveApiScript' => 'A script called on create and update API requests before an entity is saved. Use for custom validation and duplicate checking.'
    ],
    'tooltips' => [
      'duplicateCheckFieldList' => 'Which fields to check when performing checking for duplicates.',
      'updateDuplicateCheck' => 'Perform checking for duplicates when updating a record.',
      'optimisticConcurrencyControl' => 'Prevents writing conflicts.',
      'stars' => 'The ability to star records. Stars can be used by users to bookmark records.',
      'statusField' => 'Las actualizaciones de este campo se registran en la historia.',
      'textFilterFields' => 'Campos utilizados por la búsqueda de texto.',
      'stream' => 'Marque para que la entidad tenga historia.',
      'disabled' => 'Marque si no necesita esta entidad en su sistema.',
      'linkAudited' => 'Crear un registro relacionado y vincularlo con el registro existente, hará que se registre en la historia.',
      'linkMultipleField' => 'El campo de relaciones múltiples proporciona una manera práctica de editar relaciones. No lo use si puede tener un gran número de registros relacionados.',
      'linkSelectFilter' => 'A primary filter to apply by default when selecting a record.',
      'entityType' => 'Base: Sin elementos adicionales 

Base Plus - Similar a Posibles clientes y Oportunidades (tiene paneles de Actividades planeadas, Historial de actividades y Tareas).

Evento - Similar a Reuniones y Llamadas (disponible en Calendario y en el Panel de Actividades).

Persona - Similar a Contacto.

Empresa - Similar a Cuenta.',
      'countDisabled' => 'El número total no se mostrará en la vista de lista. Puede disminuir el tiempo de carga cuando la tabla DB es grande.',
      'fullTextSearch' => 'Se requiere ejecutar la reconstrucción.',
      'activityStatusList' => 'Status values determining that an activity record should be displayed in the Activity panel and considered as actual.',
      'historyStatusList' => 'Status values determining that an activity record should be displayed in the History panel.',
      'completedStatusList' => 'Status values determining that an activity is completed.',
      'canceledStatusList' => 'Status values determining that an activity is canceled and won\'t be taken into account in free/busy ranges.'
    ]
  ],
  'Export' => [
    'fields' => [
      'exportAllFields' => 'Exportar todos los campos',
      'fieldList' => 'Lista de campos',
      'format' => 'Formato',
      'status' => 'Status',
      'xlsxLite' => 'Lite',
      'xlsxRecordLinks' => 'Record Links',
      'xlsxTitle' => 'Title'
    ],
    'options' => [
      'format' => [
        'csv' => 'CSV',
        'xlsx' => 'XLSX (Excel)'
      ],
      'status' => [
        'Pending' => 'Pending',
        'Running' => 'Running',
        'Success' => 'Success',
        'Failed' => 'Failed'
      ]
    ],
    'tooltips' => [
      'xlsxLite' => 'Consumes much less memory. Recommended if a big number of records is exported.',
      'xlsxTitle' => 'Print a title and current date in the header.'
    ],
    'messages' => [
      'exportProcessed' => 'Export has been processed. Download the [file]({url}).',
      'infoText' => 'The export is being processed in idle by cron. It can take some time to finish. Closing this modal dialog won\'t affect the execution process.'
    ]
  ],
  'Extension' => [
    'fields' => [
      'name' => 'Nombre',
      'version' => 'Versión',
      'description' => 'Descripción',
      'isInstalled' => 'Instalado',
      'checkVersionUrl' => 'Una URL para verificar nuevas versiones'
    ],
    'labels' => [
      'Uninstall' => 'Desinstalar',
      'Install' => 'Instalar'
    ],
    'messages' => [
      'uninstalled' => 'Extensión {name} ha sido desinstalada',
      'fileExceedsMaxUploadSize' => 'The file size exceeds the max upload size {maxSize}. Consider increasing `post_max_size` or install the extension via CLI.'
    ]
  ],
  'ExternalAccount' => [
    'labels' => [
      'Connect' => 'Conectar',
      'Disconnect' => 'Desconectar',
      'Disconnected' => 'Desconectado',
      'Connected' => 'Conectado'
    ],
    'help' => [],
    'messages' => [
      'externalAccountNoConnectDisabled' => 'External account for integration \'{integration}\' has been disabled due not being able to connect.'
    ]
  ],
  'FieldManager' => [
    'labels' => [
      'Dynamic Logic' => 'Lógica dinámica',
      'Name' => 'Nombre',
      'Label' => 'Etiqueta',
      'Type' => 'Tipo'
    ],
    'options' => [
      'dateTimeDefault' => [
        '' => 'Nada',
        'javascript: return this.dateTime.getNow(1);' => 'Ahora',
        'javascript: return this.dateTime.getNow(5);' => 'Ahora (5m)',
        'javascript: return this.dateTime.getNow(15);' => 'Ahora (15m)',
        'javascript: return this.dateTime.getNow(30);' => 'Ahora (30m)',
        'javascript: return this.dateTime.getDateTimeShiftedFromNow(1, \'hours\', 15);' => '+1 hora',
        'javascript: return this.dateTime.getDateTimeShiftedFromNow(2, \'hours\', 15);' => '+2 horas',
        'javascript: return this.dateTime.getDateTimeShiftedFromNow(3, \'hours\', 15);' => '+3 horas',
        'javascript: return this.dateTime.getDateTimeShiftedFromNow(4, \'hours\', 15);' => '+4 horas',
        'javascript: return this.dateTime.getDateTimeShiftedFromNow(5, \'hours\', 15);' => '+5 horas',
        'javascript: return this.dateTime.getDateTimeShiftedFromNow(6, \'hours\', 15);' => '+6 horas',
        'javascript: return this.dateTime.getDateTimeShiftedFromNow(7, \'hours\', 15);' => '+7 horas',
        'javascript: return this.dateTime.getDateTimeShiftedFromNow(8, \'hours\', 15);' => '+8 horas',
        'javascript: return this.dateTime.getDateTimeShiftedFromNow(9, \'hours\', 15);' => '+9 horas',
        'javascript: return this.dateTime.getDateTimeShiftedFromNow(10, \'hours\', 15);' => '+10 horas',
        'javascript: return this.dateTime.getDateTimeShiftedFromNow(11, \'hours\', 15);' => '+11 horas',
        'javascript: return this.dateTime.getDateTimeShiftedFromNow(12, \'hours\', 15);' => '+12 horas',
        'javascript: return this.dateTime.getDateTimeShiftedFromNow(1, \'days\', 15);' => '+1 día',
        'javascript: return this.dateTime.getDateTimeShiftedFromNow(2, \'days\', 15);' => '+2 días',
        'javascript: return this.dateTime.getDateTimeShiftedFromNow(3, \'days\', 15);' => '+3 días',
        'javascript: return this.dateTime.getDateTimeShiftedFromNow(4, \'days\', 15);' => '+4 días',
        'javascript: return this.dateTime.getDateTimeShiftedFromNow(5, \'days\', 15);' => '+5 días',
        'javascript: return this.dateTime.getDateTimeShiftedFromNow(6, \'days\', 15);' => '+6 días',
        'javascript: return this.dateTime.getDateTimeShiftedFromNow(1, \'week\', 15);' => '+1 semana'
      ],
      'dateDefault' => [
        '' => 'Nada',
        'javascript: return this.dateTime.getToday();' => 'Hoy',
        'javascript: return this.dateTime.getDateShiftedFromToday(1, \'days\');' => '+1 días',
        'javascript: return this.dateTime.getDateShiftedFromToday(2, \'days\');' => '+2 días',
        'javascript: return this.dateTime.getDateShiftedFromToday(3, \'days\');' => '+3 días',
        'javascript: return this.dateTime.getDateShiftedFromToday(4, \'days\');' => '+4 días',
        'javascript: return this.dateTime.getDateShiftedFromToday(5, \'days\');' => '+5 días',
        'javascript: return this.dateTime.getDateShiftedFromToday(6, \'days\');' => '+6 días',
        'javascript: return this.dateTime.getDateShiftedFromToday(7, \'days\');' => '+7 días',
        'javascript: return this.dateTime.getDateShiftedFromToday(8, \'days\');' => '+8 días',
        'javascript: return this.dateTime.getDateShiftedFromToday(9, \'days\');' => '+9 días',
        'javascript: return this.dateTime.getDateShiftedFromToday(10, \'days\');' => '+10 días',
        'javascript: return this.dateTime.getDateShiftedFromToday(1, \'weeks\');' => '+1 semana',
        'javascript: return this.dateTime.getDateShiftedFromToday(2, \'weeks\');' => '+2 semanas',
        'javascript: return this.dateTime.getDateShiftedFromToday(3, \'weeks\');' => '+3 semanas',
        'javascript: return this.dateTime.getDateShiftedFromToday(1, \'months\');' => '+1 mes',
        'javascript: return this.dateTime.getDateShiftedFromToday(2, \'months\');' => '+2 meses',
        'javascript: return this.dateTime.getDateShiftedFromToday(3, \'months\');' => '+3 meses',
        'javascript: return this.dateTime.getDateShiftedFromToday(4, \'months\');' => '+4 meses',
        'javascript: return this.dateTime.getDateShiftedFromToday(5, \'months\');' => '+5 meses',
        'javascript: return this.dateTime.getDateShiftedFromToday(6, \'months\');' => '+6 meses',
        'javascript: return this.dateTime.getDateShiftedFromToday(7, \'months\');' => '+7 meses',
        'javascript: return this.dateTime.getDateShiftedFromToday(8, \'months\');' => '+8 meses',
        'javascript: return this.dateTime.getDateShiftedFromToday(9, \'months\');' => '+9 meses',
        'javascript: return this.dateTime.getDateShiftedFromToday(10, \'months\');' => '+10 meses',
        'javascript: return this.dateTime.getDateShiftedFromToday(11, \'months\');' => '+11 meses',
        'javascript: return this.dateTime.getDateShiftedFromToday(1, \'year\');' => '+1 año'
      ],
      'barcodeType' => [
        'EAN13' => 'EAN-13',
        'EAN8' => 'EAN-8',
        'EAN5' => 'EAN-5',
        'EAN2' => 'EAN-2',
        'UPC' => 'UPC (A)',
        'UPCE' => 'UPC (E)',
        'pharmacode' => 'Pharmacode',
        'QRcode' => 'Código QR'
      ],
      'globalRestrictions' => [
        'forbidden' => 'Forbidden',
        'internal' => 'Internal',
        'onlyAdmin' => 'Admin-only',
        'readOnly' => 'Read-only',
        'nonAdminReadOnly' => 'Non-admin read-only'
      ]
    ],
    'tooltips' => [
      'optionsReference' => 'Re-use options from another field.',
      'currencyDecimal' => 'Use the Decimal DB type. In the app, values will be represented as strings. Check this parameter if precision is required.',
      'cutHeight' => 'A text higher then a specified value will be cut with a \'show more\' button displayed.',
      'urlStrip' => 'Strip a protocol and a trailing slash.',
      'audited' => 'Las actualizaciones se registrarán en la historia.',
      'required' => 'El campo será obligatorio. No se puede dejar vacío.',
      'default' => 'El valor se establecerá de forma predeterminada al guardar.',
      'min' => 'Valor mínimo aceptado.',
      'max' => 'Valor máximo aceptado.',
      'seeMoreDisabled' => 'Si no se marca, los textos largos se cortarán.',
      'lengthOfCut' => 'Que largo tendrán los textos antes de ser cortados.',
      'maxLength' => 'Longitud máxima aceptable del texto.',
      'before' => 'El valor de fecha debe ser anterior al valor de fecha del campo especificado.',
      'after' => 'El valor de fecha debe ser posterior al valor de fecha del campo especificado.',
      'readOnly' => 'El usuario no puede especificar el valor del campo. Pero se puede calcular por fórmula.',
      'readOnlyAfterCreate' => 'The field value can be specified when creating a new record. After that, the field becomes read-only. It can still be calculated by formula.',
      'fileAccept' => 'Qué tipos de archivos aceptar. Es posible agregar elementos personalizados.',
      'barcodeLastChar' => 'Para el tipo EAN-13.',
      'maxFileSize' => 'Si está vacío o es 0, entonces no limitar',
      'conversionDisabled' => 'The currency conversion action won\'t be applied to this field.',
      'pattern' => 'A regular expression to check a field value against. Define an expression or select a predefined one.',
      'options' => 'A list of possible values and their labels.',
      'optionsArray' => 'A list of possible values and their labels. If empty, the field will allow entering custom values.',
      'maxCount' => 'Maximum number of items allowed to be selected.',
      'displayAsList' => 'Each item in a new line.',
      'optionsVarchar' => 'A list of autocomplete values.',
      'linkReadOnly' => 'Field value can\'t be specified by user. But can be calculated by formula.

It will also disable the ability to create a related record from relationship panels.',
      'relateOnImport' => 'When importing with this field, it will automatically relate a record with a matching foreign record. Use this functionality only if the foreign field is considered as unique.'
    ],
    'fieldParts' => [
      'address' => [
        'street' => 'Calle',
        'city' => 'Ciudad',
        'state' => 'Estado',
        'country' => 'País',
        'postalCode' => 'Código Postal',
        'map' => 'Mapa'
      ],
      'personName' => [
        'salutation' => 'Saludo',
        'first' => 'Nombre',
        'middle' => 'Medio',
        'last' => 'Apellido'
      ],
      'currency' => [
        'converted' => '(Convertido)',
        'currency' => '(Moneda)'
      ],
      'datetimeOptional' => [
        'date' => 'Fecha'
      ]
    ],
    'fieldInfo' => [
      'varchar' => 'Un texto de una sola línea.',
      'enum' => 'En la casilla de selección, solo se puede seleccionar un valor.',
      'text' => 'Un texto de varias líneas con soporte de rebajas.',
      'date' => 'Fecha sin hora.',
      'datetime' => 'Fecha y hora',
      'currency' => 'Un valor de moneda. Un número flotante con un código de moneda.',
      'int' => 'Un número entero.',
      'float' => 'Un número con una parte decimal.',
      'bool' => 'Una casilla de verificación. Dos valores posibles: verdadero y falso.',
      'multiEnum' => 'Se puede seleccionar una lista de valores, múltiples valores. La lista está ordenada.',
      'checklist' => 'Una lista de casillas de verificación.',
      'array' => 'Una lista de valores, similar al campo Multi-Enum.',
      'address' => 'Una dirección con calle, ciudad, estado, código postal y país.',
      'url' => 'Para almacenar enlaces.',
      'urlMultiple' => 'Multiple links.',
      'wysiwyg' => 'Un texto con soporte HTML.',
      'file' => 'Para cargar archivos.',
      'image' => 'Para cargar imágenes.',
      'attachmentMultiple' => 'Permite cargar varios archivos.',
      'number' => 'Un número de tipo de cadena que se incrementa automáticamente con un posible prefijo y una longitud específica.',
      'autoincrement' => 'Un número entero generado de solo lectura que se incrementa automáticamente.',
      'barcode' => 'Un código de barras. Puede imprimirse en PDF.',
      'email' => 'Un conjunto de direcciones de correo electrónico con sus parámetros: inhabilitado, no válido, principal.',
      'phone' => 'Un conjunto de números de teléfono con sus parámetros: tipo, inhabilitado, no válido, principal.',
      'foreign' => 'Un campo de un registro relacionado. Solo lectura.',
      'link' => 'Un registro relacionado a través de la relación Pertenece a (varios a uno o uno a uno).',
      'linkParent' => 'Un registro relacionado a través de la relación Pertenece a los padres. Puede ser de diferentes tipos de entidad.',
      'linkMultiple' => 'A set of records related through Has-Many (many-to-many or one-to-many) relationship. Not all relationships have their link-multiple fields. Only those do, where Link-Multiple parameter(s) is enabled.'
    ],
    'messages' => [
      'confirmRemove' => 'Are you sure you want to remove the *{field}* field?

Field removal does not remove data from the database. Data from the database will be removed if you run hard rebuild.',
      'fieldNameIsNotAllowed' => 'Field name \'{field}\' is not allowed.',
      'fieldAlreadyExists' => 'Field \'{field}\' already exists in \'{entityType}\'.',
      'linkWithSameNameAlreadyExists' => 'Link with the name \'{field}\' already exists in \'{entityType}\'.'
    ]
  ],
  'Formula' => [
    'labels' => [
      'Check Syntax' => 'Check Syntax',
      'Run' => 'Run'
    ],
    'fields' => [
      'target' => 'Target',
      'targetType' => 'Target Type',
      'script' => 'Script',
      'output' => 'Output',
      'error' => 'Error'
    ],
    'messages' => [
      'runSuccess' => 'Executed successfully.',
      'runError' => 'Error.',
      'checkSyntaxSuccess' => 'Syntax is correct.',
      'checkSyntaxError' => 'Syntax error.',
      'emptyScript' => 'Script is empty.'
    ],
    'tooltips' => [
      'output' => 'Print values with the function `output\\printLine`.'
    ]
  ],
  'Global' => [
    'scopeNames' => [
      'Note' => 'Note',
      'Email' => 'Correo electrónico',
      'User' => 'Usuario',
      'Team' => 'Equipo',
      'Role' => 'Rol',
      'EmailTemplate' => 'Plantilla de Correo',
      'EmailTemplateCategory' => 'Categorías de plantillas de correo electrónico',
      'EmailAccount' => 'Cuenta de correo personal',
      'EmailAccountScope' => 'Cuenta de correo personal',
      'OutboundEmail' => 'Correo Saliente',
      'ScheduledJob' => 'Tarea Programada',
      'ExternalAccount' => 'Cuenta Externa',
      'Extension' => 'Extensión',
      'Dashboard' => 'Escritorio',
      'InboundEmail' => 'Cuenta de correo grupal',
      'Stream' => 'Historia',
      'Import' => 'Importar',
      'ImportError' => 'Import Error',
      'Template' => 'Plantilla',
      'Job' => 'Trabajo',
      'EmailFilter' => 'Filtro de correo',
      'Portal' => 'Portal',
      'PortalRole' => 'Rol del portal',
      'Attachment' => 'Adjunto',
      'EmailFolder' => 'Carpeta de correo electrónico',
      'GroupEmailFolder' => 'Group Email Folder',
      'PortalUser' => 'Usuario del portal',
      'ApiUser' => 'Usuario de API',
      'ScheduledJobLogRecord' => 'Registro del registro de trabajo programado',
      'PasswordChangeRequest' => 'Solicitar Cambio de Contraseña',
      'ActionHistoryRecord' => 'Registro del histórico',
      'AuthToken' => 'Token de autenticación',
      'UniqueId' => 'ID Único',
      'LastViewed' => 'Historial de acciones',
      'Settings' => 'Ajustes',
      'FieldManager' => 'Administrador de campos',
      'Integration' => 'Integración',
      'LayoutManager' => 'Administrador de diseño',
      'EntityManager' => 'Gestionar de entidades',
      'Export' => 'Exportar',
      'DynamicLogic' => 'Lógica dinámica',
      'DashletOptions' => 'Ajustes de cajas',
      'Admin' => 'Administrador',
      'Global' => 'Global',
      'Preferences' => 'Preferencias',
      'EmailAddress' => 'Correo electrónico',
      'PhoneNumber' => 'Número de teléfono',
      'AppLogRecord' => 'App Log Record',
      'AuthLogRecord' => 'Entrada del registro de autenticación',
      'AuthFailLogRecord' => 'Entrada de registros de fallos de autenticación ',
      'LeadCapture' => 'Punto de entrada de captura de clientes potenciales',
      'LeadCaptureLogRecord' => 'Entrada del registro de captura de clientes potenciales',
      'ArrayValue' => 'Valor de matriz',
      'DashboardTemplate' => 'Plantilla de escritorio',
      'Currency' => 'Divisa',
      'LayoutSet' => 'Conjunto de diseño',
      'Webhook' => 'Webhook',
      'WebhookQueueItem' => 'Webhook Queue Item',
      'Mass Action' => 'Mass Action',
      'WorkingTimeCalendar' => 'Working Time Calendar',
      'WorkingTimeRange' => 'Working Time Exception',
      'AuthenticationProvider' => 'Authentication Provider',
      'GlobalStream' => 'Global Stream',
      'AddressCountry' => 'Address Country',
      'Account' => 'Cuenta',
      'Contact' => 'Contacto',
      'Lead' => 'Posible cliente',
      'Target' => 'Objetivo',
      'Opportunity' => 'Oportunidad',
      'Meeting' => 'Reunión',
      'Calendar' => 'Calendario',
      'Call' => 'Llamada',
      'Task' => 'Tarea',
      'Case' => 'Ticket',
      'Document' => 'Documento',
      'DocumentFolder' => 'Carpeta de documento',
      'Campaign' => 'Campaña',
      'TargetList' => 'Lista de objetivos',
      'MassEmail' => 'Correo masivo',
      'EmailQueueItem' => 'Elemento en cola de correos',
      'CampaignTrackingUrl' => 'URL de seguimiento',
      'Activities' => 'Actividades',
      'KnowledgeBaseArticle' => 'Artículo de la base de conocimiento',
      'KnowledgeBaseCategory' => 'Categoría de la base de conocimiento',
      'CampaignLogRecord' => 'Registro del registro de la campaña'
    ],
    'scopeNamesPlural' => [
      'Note' => 'Notes',
      'Email' => 'Correos',
      'User' => 'Usuarios',
      'Team' => 'Equipos',
      'Role' => 'Roles',
      'EmailTemplate' => 'Plantillas de correo',
      'EmailTemplateCategory' => 'Categorías de plantillas de correo electrónico',
      'EmailAccount' => 'Cuentas de correo personales',
      'EmailAccountScope' => 'Cuentas de correo personales',
      'OutboundEmail' => 'Salientes',
      'ScheduledJob' => 'Tareas programadas',
      'ExternalAccount' => 'Cuentas externas',
      'Extension' => 'Extensiones',
      'Dashboard' => 'Escritorio',
      'InboundEmail' => 'Cuentas de correo grupales',
      'EmailAddress' => 'Correos electrónicos',
      'PhoneNumber' => 'Números de teléfono',
      'Stream' => 'Historia',
      'Import' => 'Importar',
      'ImportError' => 'Import Errors',
      'Template' => 'Plantillas',
      'Job' => 'Trabajos',
      'EmailFilter' => 'Filtros',
      'Portal' => 'Portales',
      'PortalRole' => 'Roles del portal',
      'Attachment' => 'Adjuntos',
      'EmailFolder' => 'Carpetas de correo',
      'GroupEmailFolder' => 'Group Email Folders',
      'PortalUser' => 'Usuarios del portal',
      'ApiUser' => 'Usuarios de API',
      'ScheduledJobLogRecord' => 'Registros del registro de trabajo programado',
      'PasswordChangeRequest' => 'Solicitar Cambios de Contraseñas',
      'ActionHistoryRecord' => 'Histórico',
      'AuthToken' => 'Tokens',
      'UniqueId' => 'ID Únicos',
      'LastViewed' => 'Historial de acciones',
      'AppLogRecord' => 'App Log',
      'AuthLogRecord' => 'Registros de autenticación',
      'AuthFailLogRecord' => 'Registros de fallos de autenticación',
      'LeadCapture' => 'Captura de clientes potenciales',
      'LeadCaptureLogRecord' => 'Registros de captura de clientes potenciales',
      'ArrayValue' => 'Valor de matriz',
      'DashboardTemplate' => 'Plantilla de escritorio',
      'Currency' => 'Divisa',
      'LayoutSet' => 'Conjuntos de diseño',
      'Webhook' => 'Webhooks',
      'WebhookQueueItem' => 'Webhook Queue Items',
      'WorkingTimeCalendar' => 'Working Time Calendars',
      'WorkingTimeRange' => 'Working Time Exceptions',
      'AuthenticationProvider' => 'Authentication Providers',
      'GlobalStream' => 'Global Stream',
      'AddressCountry' => 'Address Countries',
      'Account' => 'Cuentas',
      'Contact' => 'Contactos',
      'Lead' => 'Posibles clientes',
      'Target' => 'Objetivos',
      'Opportunity' => 'Oportunidades',
      'Meeting' => 'Reuniones',
      'Calendar' => 'Calendario',
      'Call' => 'Llamadas',
      'Task' => 'Tareas',
      'Case' => 'Tickets',
      'Document' => 'Documentos',
      'DocumentFolder' => 'Carpetas de documentos',
      'Campaign' => 'Campañas',
      'TargetList' => 'Lista de objetivos',
      'MassEmail' => 'Correos masivos',
      'EmailQueueItem' => 'Elementos en cola de correos',
      'CampaignTrackingUrl' => 'URLs de seguimiento',
      'Activities' => 'Actividades',
      'KnowledgeBaseArticle' => 'Base de conocimiento',
      'KnowledgeBaseCategory' => 'Categorías de la base de conocimiento',
      'CampaignLogRecord' => 'Registros del registro de la campaña'
    ],
    'labels' => [
      'Previous Page' => 'Previous Page',
      'Next Page' => 'Next Page',
      'First Page' => 'First Page',
      'Last Page' => 'Last Page',
      'Page' => 'Page',
      'Sort' => 'Sort',
      'Misc' => 'Misceláneos',
      'Merge' => 'Unir',
      'None' => 'Ninguno',
      'Home' => 'Inicio',
      'by' => 'por',
      'Proceed' => 'Continuar',
      'Saved' => 'Guardado',
      'Error' => 'Error',
      'Select' => 'Seleccionar',
      'Not valid' => 'No válido',
      'Please wait...' => 'Por favor espere...',
      'Please wait' => 'Por favor espere',
      'Attached' => 'Adjunto',
      'Loading...' => 'Cargando...',
      'Uploading...' => 'Subiendo...',
      'Sending...' => 'Enviando...',
      'Merged' => 'Fusionado',
      'Removed' => 'Eliminado',
      'Posted' => 'Publicado',
      'Linked' => 'Enlazado',
      'Unlinked' => 'Desenlazado',
      'Done' => 'Hecho',
      'Access denied' => 'Acceso denegado',
      'Not found' => 'No encontrado',
      'Access' => 'Acceso',
      'Are you sure?' => '¿Está seguro?',
      'Record has been removed' => 'Registro Eliminado',
      'Wrong username/password' => 'Nombre de usuario/contraseña incorrectos',
      'Post cannot be empty' => 'La entrada no puede estar vacia',
      'Username can not be empty!' => '¡El nombre de usuario no puede estar vacío!',
      'Cache is not enabled' => 'La caché no está habilitada',
      'Cache has been cleared' => 'La caché fue limpiada correctamente',
      'Rebuild has been done' => 'El sistema se ha reconstruido correctamente',
      'Return to Application' => 'Volver a la aplicación',
      'Modified' => 'Modificado',
      'Created' => 'Creado',
      'Create' => 'Crear',
      'create' => 'crear',
      'Overview' => 'General',
      'Details' => 'Detalles',
      'Add Field' => 'Añadir Campo',
      'Add Dashlet' => 'Añadir Caja',
      'Filter' => 'Filtro',
      'Edit Dashboard' => 'Editar escritorio',
      'Add' => 'Añadir',
      'Add Item' => 'Agregar elemento',
      'Reset' => 'Resetear',
      'Menu' => 'Menú',
      'More' => 'Más',
      'Search' => 'Buscar',
      'Only My' => 'Solo míos',
      'Open' => 'Abiertos',
      'Admin' => 'Administrador',
      'About' => 'Acerca',
      'Refresh' => 'Actualizar',
      'Remove' => 'Eliminar',
      'Restore' => 'Restaurar',
      'Options' => 'Ajustes',
      'Username' => 'Nombre de usuario',
      'Password' => 'Contraseña',
      'Login' => 'Entrar',
      'Log Out' => 'Salir',
      'Log in' => 'Log in',
      'Log in as' => 'Log in as',
      'Sign in' => 'Sign in',
      'Preferences' => 'Preferencias',
      'State' => 'Estado',
      'Street' => 'Calle',
      'Country' => 'País',
      'City' => 'Ciudad',
      'PostalCode' => 'Código Postal',
      'Star' => 'Star',
      'Unstar' => 'Unstar',
      'Starred' => 'Starred',
      'Followed' => 'Siguiendo',
      'Follow' => 'Seguir',
      'Followers' => 'Seguidores',
      'Clear Local Cache' => 'Borrar la caché local',
      'Actions' => 'Acciones',
      'Delete' => 'Borrar',
      'Update' => 'Guardar',
      'Save' => 'Guardar',
      'Edit' => 'Editar',
      'View' => 'Ver',
      'Cancel' => 'Cancelar',
      'Apply' => 'Aplicar',
      'Unlink' => 'Desenlazar',
      'Mass Update' => 'Actualización masiva',
      'Export' => 'Exportar',
      'No Data' => 'Sin Datos',
      'No Access' => 'Sin acceso',
      'All' => 'Todos',
      'Active' => 'Activo',
      'Inactive' => 'Inactivo',
      'Write your comment here' => 'Escriba su comentario aquí',
      'Post' => 'Publicar',
      'Stream' => 'Historia',
      'Show more' => 'Mostrar mas',
      'Dashlet Options' => 'Ajustes de cajas',
      'Full Form' => 'Formulario Completo',
      'Insert' => 'Insertar',
      'Person' => 'Persona',
      'First Name' => 'Nombre',
      'Last Name' => 'Apellidos',
      'Middle Name' => 'Segundo nombre',
      'Original' => 'Original',
      'You' => 'Tu',
      'you' => 'tu',
      'change' => 'cambiar',
      'Change' => 'Cambio',
      'Primary' => 'Principal',
      'Save Filter' => 'Guardar Filtro',
      'Remove Filter' => 'Remove Filter',
      'Ready' => 'Ready',
      'Administration' => 'Administración',
      'Run Import' => 'Ejecutar importación',
      'Duplicate' => 'Duplicar',
      'Notifications' => 'Notificaciones',
      'Mark all read' => 'Marcar todos como leído',
      'See more' => 'Ver más',
      'Today' => 'Hoy',
      'Tomorrow' => 'Mañana',
      'Yesterday' => 'Ayer',
      'Submit' => 'Enviar',
      'Close' => 'Cerrar',
      'Yes' => 'Si',
      'No' => 'No',
      'Select All Results' => 'Seleccionar todos los resultados',
      'Value' => 'Valor',
      'Current version' => 'Versión actual',
      'List View' => 'Vista de Lista',
      'Tree View' => 'Vista de árbol',
      'Unlink All' => 'Desenlazar todo',
      'Total' => 'Total',
      'Print' => 'Print',
      'Print to PDF' => 'Imprimir PDF',
      'Default' => 'Por defecto',
      'Number' => 'Número',
      'From' => 'De',
      'To' => 'Para',
      'Create Post' => 'Crear entrada',
      'Previous Entry' => 'Entrada anterior',
      'Next Entry' => 'Siguiente Entrada',
      'View List' => 'Ver lista completa',
      'Attach File' => 'Adjuntar archivo',
      'Skip' => 'Omitir',
      'Attribute' => 'Atributo',
      'Function' => 'Función',
      'Self-Assign' => 'Autoasignar',
      'Self-Assigned' => 'Autosegnado',
      'Expand' => 'Expandir',
      'Collapse' => 'Contraer',
      'New notifications' => 'Nuevas notificaciones',
      'Manage Categories' => 'Administrar categorías',
      'Manage Folders' => 'Administrar carpetas',
      'Convert to' => 'Convertir a',
      'View Personal Data' => 'Ver datos personales',
      'Personal Data' => 'Información personal',
      'Erase' => 'Borrar',
      'View Followers' => 'Ver seguidores',
      'Convert Currency' => 'Convertir moneda',
      'View on Map' => 'Ver en el mapa',
      'Preview' => 'Avance',
      'Move Over' => 'Moverse',
      'Up' => 'Up',
      'Save & Continue Editing' => 'Save & Continue Editing',
      'Save & New' => 'Save & New',
      'Field' => 'Field',
      'Resolution' => 'Resolution',
      'Resolve Conflict' => 'Resolve Conflict',
      'Download' => 'Download',
      'Global Search' => 'Global Search',
      'Show Navigation Panel' => 'Show Navigation Panel',
      'Hide Navigation Panel' => 'Hide Navigation Panel',
      'Copy to Clipboard' => 'Copy to Clipboard',
      'Copied to clipboard' => 'Copied to clipboard',
      'Audit Log' => 'Audit Log',
      'View Audit Log' => 'View Audit Log',
      'Schedule' => 'Schedule',
      'Log' => 'Log',
      'Scheduler' => 'Programador',
      'Create InboundEmail' => 'Crear correo grupal',
      'Activities' => 'Actividades',
      'History' => 'Historial de actividades',
      'Attendees' => 'Asistentes',
      'Schedule Meeting' => 'Programar reunión',
      'Schedule Call' => 'Programar llamada',
      'Compose Email' => 'Escribir correo',
      'Log Meeting' => 'Registrar reunión',
      'Log Call' => 'Registrar llamada',
      'Archive Email' => 'Nuevo Correo Archivado',
      'Create Task' => 'Crear tarea',
      'Tasks' => 'Tareas',
      'Merging...' => 'Fusionando...',
      'Removing...' => 'Removiendo...',
      'Unlinking...' => 'Desenlazando...',
      'Posting...' => 'Publicando...',
      'Saving...' => 'Guardando...'
    ],
    'messages' => [
      'pleaseWait' => 'Por favor espere...',
      'loading' => 'Cargando...',
      'saving' => 'Guardando...',
      'confirmLeaveOutMessage' => '¿Seguro que quieres salir del formulario?',
      'notModified' => 'Usted no ha modificado el registro',
      'duplicate' => 'El registro que está creando parece ser un duplicado',
      'dropToAttach' => 'Arrastre para adjuntar',
      'pageNumberIsOutOfBound' => 'Page number is out of bound',
      'fieldUrlExceedsMaxLength' => 'Encoded URL exceeds max length of {maxLength}',
      'fieldNotMatchingPattern' => '{field} does not match the pattern `{pattern}`',
      'fieldNotMatchingPattern$noBadCharacters' => '{field} contains not allowed characters',
      'fieldNotMatchingPattern$noAsciiSpecialCharacters' => '{field} should not contain ASCII special characters',
      'fieldNotMatchingPattern$latinLetters' => '{field} can contain only latin letters',
      'fieldNotMatchingPattern$latinLettersDigits' => '{field} can contain only latin letters and digits',
      'fieldNotMatchingPattern$latinLettersDigitsWhitespace' => '{field} can contain only latin letters, digits and whitespace',
      'fieldNotMatchingPattern$latinLettersWhitespace' => '{field} can contain only latin letters and whitespace',
      'fieldNotMatchingPattern$digits' => '{field} can contain only digits',
      'fieldNotMatchingPattern$uriOptionalProtocol' => '{field} must be a valid URL',
      'fieldNotMatchingPattern$phoneNumberLoose' => '{field} contains characters not allowed in a phone number',
      'fieldInvalid' => '{campo} no es válido',
      'fieldIsRequired' => '{field} es requerido',
      'fieldPhoneInvalid' => '{field} is invalid',
      'fieldPhoneInvalidCode' => 'Invalid country code',
      'fieldPhoneTooShort' => '{field} is too short',
      'fieldPhoneTooLong' => '{field} is too long',
      'fieldPhoneInvalidCharacters' => 'Only digits, latin letters and characters `-+_@:#().` are allowed',
      'fieldPhoneExtensionTooLong' => 'Extension should not be longer than {maxLength}',
      'fieldShouldBeEmail' => '{field} debe ser un correo electrónico válido',
      'fieldShouldBeFloat' => '{field} debe ser un decimal válido',
      'fieldShouldBeInt' => '{field} debe ser un entero válido',
      'fieldShouldBeNumber' => '{field} should be a valid number',
      'fieldShouldBeDate' => '{field} debe ser una fecha válida',
      'fieldShouldBeDatetime' => '{field} debe ser una fecha válida fecha/hora',
      'fieldShouldAfter' => '{field} debe estar después de {otherField}',
      'fieldShouldBefore' => '{field} debe estar antes de {otherField}',
      'fieldShouldBeBetween' => '{field} debe estar entre {min} y {max}',
      'fieldShouldBeLess' => '{field} no debería ser mayor que {value}',
      'fieldShouldBeGreater' => '{field} no debería ser menor que {value}',
      'fieldBadPasswordConfirm' => '{field} confirmado de forma incorrecta',
      'fieldMaxFileSizeError' => 'El archivo no puede exeder los {max} Mb',
      'fieldValueDuplicate' => 'Valor duplicado',
      'fieldIsUploading' => 'Subida en progreso',
      'fieldExceedsMaxCount' => 'El recuento excede el máximo permitido {maxCount}',
      'barcodeInvalid' => '{field} is not valid {type}',
      'arrayItemMaxLength' => 'Item shouldn\'t be longer than {max} characters',
      'resetPreferencesDone' => 'Preferencias se ha restablecido a los valores predeterminados',
      'confirmation' => '¿Está seguro?',
      'unlinkAllConfirmation' => '¿Seguro que deseas desvincular todos los registros relacionados?',
      'resetPreferencesConfirmation' => '¿Está seguro que desea restablecer las preferencias?',
      'removeRecordConfirmation' => '¿Está seguro que quiere eliminar los registros?',
      'unlinkRecordConfirmation' => '¿Está seguro que quiere desenlazar la relación?',
      'removeSelectedRecordsConfirmation' => '¿Está seguro que quiere eliminar los registros seleccionados?',
      'unlinkSelectedRecordsConfirmation' => '¿Está seguro de que desea desvincular los registros seleccionados?',
      'massUpdateResult' => '{count} registros se han actualizado',
      'massUpdateResultSingle' => '{count} registro ha sido actualizado',
      'recalculateFormulaConfirmation' => '¿Está seguro de que desea volver a calcular la fórmula para los registros seleccionados?',
      'noRecordsUpdated' => 'Ningún registro fue actualizado',
      'massRemoveResult' => '{count} registros se han eliminado',
      'massRemoveResultSingle' => '{count} registro se ha eliminado',
      'noRecordsRemoved' => 'Ningún registro fue eliminado',
      'clickToRefresh' => 'Clic para actualizar',
      'writeYourCommentHere' => 'Escriba su comentario aquí',
      'writeMessageToUser' => 'Escribir un mensaje a {user}',
      'writeMessageToSelf' => 'Escribir un mensaje en tu historia',
      'typeAndPressEnter' => 'Escriba y presione enter',
      'checkForNewNotifications' => 'Comprobar si hay nuevas notificaciones',
      'checkForNewNotes' => 'Comprobar si hay actualizaciones en la historia',
      'internalPost' => 'El puesto será visto solo por los usuarios internos',
      'internalPostTitle' => 'El mensaje es visto solo por usuarios internos',
      'done' => 'Hecho',
      'notUpdated' => 'No actualizado',
      'confirmMassFollow' => '¿Está seguro que desea seguir los registros seleccionados?',
      'confirmMassUnfollow' => '¿Está seguro que desea dejar de seguir los registros seleccionados?',
      'massFollowResult' => 'Se han seguido {count} registros',
      'massUnfollowResult' => 'Se han dejado de seguir {count} registros',
      'massFollowResultSingle' => 'Se han seguido {count} registro',
      'massUnfollowResultSingle' => 'Se han dejado de seguir {count} registro',
      'massFollowZeroResult' => 'Nada se siguió',
      'massUnfollowZeroResult' => 'Nada se dejó de seguir',
      'erasePersonalDataConfirmation' => 'Los campos marcados se borrarán permanentemente. ¿Estás seguro?',
      'maintenanceModeError' => 'The application currently is in maintenance mode.',
      'maintenanceMode' => 'La aplicación actualmente está en modo de mantenimiento. Solo los usuarios administradores tienen acceso.

El modo de mantenimiento se puede deshabilitar en Administración → Ajustes.',
      'resolveSaveConflict' => 'The record has been modified. You need to resolve the conflict before you can save the record.',
      'massPrintPdfMaxCountError' => 'No se puede imprimir más que {maxCount} registros.',
      'massActionProcessed' => 'Mass action has been processed.',
      'validationFailure' => 'Backend validation failure.

Field: `{field}`
Validation: `{type}`',
      'extensionLicenseInvalid' => 'Invalid \'{name}\' extension license.',
      'extensionLicenseExpired' => 'The \'{name}\' extension license subscription has expired.',
      'extensionLicenseSoftExpired' => 'The \'{name}\' extension license subscription has expired.',
      'confirmAppRefresh' => 'The application has been updated. It is recommended to refresh the page to ensure the proper functioning.',
      'loggedOutLeaveOut' => 'Logged out. The session is inactive. You may lose unsaved form data after page refresh. You may need to make a copy.',
      'noAccessToRecord' => 'Operation requires `{action}` access to record.',
      'noAccessToForeignRecord' => 'Operation requires `{action}` access to foreign record.',
      'noLinkAccess' => 'Can\'t relate with {foreignEntityType} record through the link \'{link}\'. No access.',
      'cannotUnrelateRequiredLink' => 'Can\'t unrelate required link.',
      'cannotRelateNonExisting' => 'Can\'t relate with non-existing {foreignEntityType} record.',
      'cannotRelateForbidden' => 'Can\'t relate with forbidden {foreignEntityType} record. `{action}` access required.',
      'cannotRelateForbiddenLink' => 'No access to link \'{link}\'.',
      'cannotLinkAlreadyLinked' => 'Cannot link an already linked record.',
      'error404' => 'The url you requested can\'t be handled.',
      'error403' => 'You don\'t have an access to this area.',
      'emptyMassUpdate' => 'No fields available for Mass Update.',
      'attemptIntervalFailure' => 'The operation is not allowed during a specific time interval. Wait for some time before the next attempt.',
      'confirmRestoreFromAudit' => 'The previous values will be set in a form. Then you can save the record to restore the previous values.',
      'starsLimitExceeded' => 'The number of stars exceeded the limit.',
      'select2OrMoreRecords' => 'Select 2 or more records',
      'selectNotMoreThanNumberRecords' => 'Select not more than {number} records',
      'selectAtLeastOneRecord' => 'Select at least one record',
      'duplicateConflict' => 'A record already exists.',
      'posting' => 'Publicando...'
    ],
    'boolFilters' => [
      'onlyMy' => 'Solo míos',
      'onlyMyTeam' => 'Mi equipo',
      'followed' => 'Siguiendo'
    ],
    'presetFilters' => [
      'followed' => 'Siguiendo',
      'all' => 'Todos',
      'starred' => 'Starred'
    ],
    'massActions' => [
      'delete' => 'Delete',
      'remove' => 'Eliminar',
      'merge' => 'Unir',
      'update' => 'Update',
      'massUpdate' => 'Actualización masiva',
      'unlink' => 'Desvincular',
      'export' => 'Exportar',
      'follow' => 'Seguir',
      'unfollow' => 'Dejar de seguir',
      'convertCurrency' => 'Convertir moneda',
      'recalculateFormula' => 'Recalcular fórmula',
      'printPdf' => 'Print to PDF
'
    ],
    'fields' => [
      'name' => 'Nombre',
      'firstName' => 'Nombre',
      'lastName' => 'Apellidos',
      'middleName' => 'Segundo nombre',
      'salutationName' => 'Saludo',
      'assignedUser' => 'Usuario asignado',
      'assignedUsers' => 'Usuarios asignados',
      'emailAddress' => 'Correo electrónico',
      'emailAddressData' => 'Datos de Correos electrónicos',
      'emailAddressIsOptedOut' => 'La dirección de correo electrónico está dada de baja',
      'emailAddressIsInvalid' => 'Email Address is Invalid',
      'assignedUserName' => 'Nombre de usuario asignado',
      'teams' => 'Equipos',
      'users' => 'Users',
      'createdAt' => 'Creado en',
      'modifiedAt' => 'Modificado el',
      'createdBy' => 'Creado por',
      'modifiedBy' => 'Modificado Por',
      'description' => 'Descripción',
      'address' => 'Dirección',
      'phoneNumber' => 'Teléfono',
      'phoneNumberMobile' => 'Teléfono (Móvil)',
      'phoneNumberHome' => 'Teléfono (Casa)',
      'phoneNumberFax' => 'Teléfono (Fax)',
      'phoneNumberOffice' => 'Teléfono (Oficina)',
      'phoneNumberOther' => 'Teléfono (Otro)',
      'phoneNumberData' => 'Datos del número de teléfono',
      'phoneNumberIsOptedOut' => 'El teléfono está excluido',
      'phoneNumberIsInvalid' => 'Phone Number is Invalid',
      'order' => 'Orden',
      'parent' => 'Padre',
      'children' => 'Hijos',
      'id' => 'ID',
      'ids' => 'IDs',
      'type' => 'Tipo',
      'names' => 'Nombres',
      'types' => 'Tipos',
      'targetListIsOptedOut' => 'Se dieró de baja',
      'childList' => 'Child List',
      'billingAddressCity' => 'Ciudad',
      'billingAddressCountry' => 'País',
      'billingAddressPostalCode' => 'Código Postal',
      'billingAddressState' => 'Estado',
      'billingAddressStreet' => 'Calle',
      'billingAddressMap' => 'Mapa',
      'addressCity' => 'Ciudad',
      'addressStreet' => 'Calle',
      'addressCountry' => 'País',
      'addressState' => 'Estado',
      'addressPostalCode' => 'Código Postal',
      'addressMap' => 'Mapa',
      'shippingAddressCity' => 'Ciudad (envío)',
      'shippingAddressStreet' => 'Calle (envío)',
      'shippingAddressCountry' => 'País (envío)',
      'shippingAddressState' => 'Estado (envío)',
      'shippingAddressPostalCode' => 'Código Postal (envío)',
      'shippingAddressMap' => 'Mapa (envío)'
    ],
    'links' => [
      'assignedUser' => 'Usuario asignado',
      'createdBy' => 'Creado por',
      'modifiedBy' => 'Modificado Por',
      'team' => 'Equipo',
      'roles' => 'Roles',
      'teams' => 'Equipos',
      'users' => 'Usuarios',
      'parent' => 'Padre',
      'children' => 'Hijos',
      'contacts' => 'Contactos',
      'opportunities' => 'Oportunidades',
      'leads' => 'Posibles clientes',
      'meetings' => 'Reuniones',
      'calls' => 'Llamadas',
      'tasks' => 'Tareas',
      'emails' => 'Correos',
      'accounts' => 'Cuentas',
      'cases' => 'Tickets',
      'documents' => 'Documentos',
      'account' => 'Cuenta',
      'opportunity' => 'Oportunidad',
      'contact' => 'Contacto'
    ],
    'dashlets' => [
      'Stream' => 'Historia',
      'Emails' => 'Mi bandeja de entrada',
      'Iframe' => 'Iframe',
      'Records' => 'Lista de registros',
      'Memo' => 'Memo',
      'Leads' => 'Mis posibles clientes',
      'Opportunities' => 'Mis oportunidades',
      'Tasks' => 'Mis tareas',
      'Cases' => 'Mis tickets',
      'Calendar' => 'Calendario',
      'Calls' => 'Mis llamadas',
      'Meetings' => 'Mis reuniones',
      'OpportunitiesByStage' => 'Oportunidades por Etapa',
      'OpportunitiesByLeadSource' => 'Oportunidades por toma de contacto del posible cliente',
      'SalesByMonth' => 'Ventas por mes',
      'SalesPipeline' => 'Canalización de ventas',
      'Activities' => 'Mis próximas actividades'
    ],
    'notificationMessages' => [
      'assign' => '{entityType} {entity} ha sido asignado a usted',
      'emailReceived' => 'Correo recibido de: {from}',
      'entityRemoved' => '{user} ha eliminado: {entityType} {entity}',
      'eventAttendee' => '{user} added you to {entityType} {entity}'
    ],
    'streamMessages' => [
      'post' => '{user} ha publicado en: {entityType} {entity}',
      'attach' => '{user} ha añadido un archivo adjunto en: {entityType} {entity}',
      'status' => '{user} ha actualizado el campo {field} en: {entityType} {entity}',
      'update' => '{user} ha actualizado: {entityType} {entity}',
      'postTargetTeam' => '{user} ha publicado en el equipo {target}',
      'postTargetTeams' => '{user} ha publicado en los equipos {target}',
      'postTargetPortal' => '{user} ha publicado en el portal {target}',
      'postTargetPortals' => '{user} ha publicado en los portales {target}',
      'postTarget' => '{user} ha publicado en {target}',
      'postTargetYou' => '{user} ha publicado pora usted',
      'postTargetYouAndOthers' => '{user} ha publicado para {target} y para usted',
      'postTargetAll' => '{user} ha publicado para todos',
      'postTargetSelf' => '{user} se ha enviado un mensaje a sí mismo',
      'postTargetSelfAndOthers' => '{user} ha publicado para {target} y para sí mismo',
      'mentionInPost' => '{user} ha mencionado a {mentioned} en: {entityType} {entity}',
      'mentionYouInPost' => '{user} te ha mencionado en: {entityType} {entity}',
      'mentionInPostTarget' => '{user} ha mencionado a {mentioned} en la publicación',
      'mentionYouInPostTarget' => '{user} te ha mencionado en la publicación para {target}',
      'mentionYouInPostTargetAll' => '{user} te ha mencionado en una publicación para todos',
      'mentionYouInPostTargetNoTarget' => '{user} te ha mencionado en una publicación',
      'create' => '{user} ha creado: {entityType} {entity}',
      'createThis' => '{user} ha creado: {entityType}',
      'createAssignedThis' => '{user} ha creado y se lo ha asignado a {assignee}: {entityType}',
      'createAssigned' => '{user} ha creado y se lo ha asignado a {assignee}: {entityType} {entity}',
      'createAssignedYou' => '{user} ha creado y te lo ha asignado: {entityType} {entity}',
      'createAssignedThisSelf' => '{user} ha creado y se ha asignado a sí mismo: {entityType}',
      'createAssignedSelf' => '{user} ha creado y se ha asignado a sí mismo: {entityType} {entity}',
      'assign' => '{user} ha asignado: {entityType} {entity} a {assignee}',
      'assignThis' => '{user} ha asignado {entityType} a {assignee}',
      'assignYou' => '{user} te ha asignado {entityType} {entity} a ti',
      'assignThisVoid' => '{user} ha desasignado: {entityType}',
      'assignVoid' => '{user} ha desasignado: {entityType} {entity}',
      'assignThisSelf' => '{user} se ha asignado así mismo: {entityType}',
      'assignSelf' => '{user} se ha asignado así mismo: {entityType} {entity}',
      'postThis' => '{user} ha publicado',
      'attachThis' => '{user} ha adjuntado',
      'statusThis' => '{user} ha actualizado el campo {field}',
      'updateThis' => '{user} ha actualizado: {entityType}',
      'createRelatedThis' => '{user} ha creado: {relatedEntityType} {relatedEntity}, enlazado a {entityType}',
      'createRelated' => '{user} ha creado: {relatedEntityType} {relatedEntity} enlazado a {entityType} {entity}',
      'relate' => '{user} ha enlazado {relatedEntityType} {relatedEntity} a {entityType} {entity}',
      'relateThis' => '{user} vinculado {relatedEntityType} {relatedEntity} con este {entityType}',
      'unrelate' => '{user} unlinked {relatedEntityType} {relatedEntity} from {entityType} {entity}',
      'unrelateThis' => '{user} unlinked {relatedEntityType} {relatedEntity} from this {entityType}',
      'emailReceivedFromThis' => 'Correo recibido de: {from}',
      'emailReceivedInitialFromThis' => 'Correo recibido de {from}, se ha creado: {entityType}',
      'emailReceivedThis' => 'Correo recibido',
      'emailReceivedInitialThis' => 'Correo recibido, se ha creado: {entityType}',
      'emailReceivedFrom' => 'Correo recibido de {from}, relacionado a: {entityType} {entity}',
      'emailReceivedFromInitial' => 'Correo recibido de {from}, se ha creado: {entityType} {entity}',
      'emailReceived' => 'El correo {email} ha sido recibido para el {entityType} {entity}',
      'emailReceivedInitial' => 'Correo recibido, se ha creado: {entityType} {entity}',
      'emailReceivedInitialFrom' => 'Correo recibido de {from}, se ha creado: {entityType} {entity}',
      'emailSent' => '{by} ha enviado un correo relacionado a: {entityType} {entity}',
      'emailSentThis' => '{by} ha enviado un correo',
      'eventConfirmationAccepted' => '{invitee} accepted participation in {entityType} {entity}',
      'eventConfirmationDeclined' => '{invitee} declined participation in {entityType} {entity}',
      'eventConfirmationTentative' => '{invitee} is tentative about participation in {entityType} {entity}',
      'eventConfirmationAcceptedThis' => '{invitee} accepted participation',
      'eventConfirmationDeclinedThis' => '{invitee} declined participation',
      'eventConfirmationTentativeThis' => '{invitee} is tentative about participation'
    ],
    'streamMessagesMale' => [
      'postTargetSelfAndOthers' => '{user} ha publicado para {target} y para sí mismo'
    ],
    'streamMessagesFemale' => [
      'postTargetSelfAndOthers' => '{user} ha publicado para {target} y para sí misma'
    ],
    'lists' => [
      'monthNames' => [
        0 => 'Enero',
        1 => 'Febrero',
        2 => 'Marzo',
        3 => 'Abril',
        4 => 'Mayo',
        5 => 'Junio',
        6 => 'Julio',
        7 => 'Agosto',
        8 => 'Septiembre',
        9 => 'Octubre',
        10 => 'Noviembre',
        11 => 'Diciembre'
      ],
      'monthNamesShort' => [
        0 => 'Ene',
        1 => 'Feb',
        2 => 'Mar',
        3 => 'Abr',
        4 => 'May',
        5 => 'Jun',
        6 => 'Jul',
        7 => 'Ago',
        8 => 'Sep',
        9 => 'Oct',
        10 => 'Nov',
        11 => 'Dic'
      ],
      'dayNames' => [
        0 => 'Domingo',
        1 => 'Lunes',
        2 => 'Martes',
        3 => 'Miércoles',
        4 => 'Jueves',
        5 => 'Viernes',
        6 => 'Sábado'
      ],
      'dayNamesShort' => [
        0 => 'Dom',
        1 => 'Lun',
        2 => 'Mar',
        3 => 'Mie',
        4 => 'Jue',
        5 => 'Vie',
        6 => 'Sab'
      ],
      'dayNamesMin' => [
        0 => 'Do',
        1 => 'Lu',
        2 => 'Ma',
        3 => 'Mi',
        4 => 'Ju',
        5 => 'Vi',
        6 => 'Sa'
      ]
    ],
    'durationUnits' => [
      'd' => 'd',
      'h' => 'h',
      'm' => 'm',
      's' => 's'
    ],
    'options' => [
      'salutationName' => [
        'Mr.' => 'Sr.',
        'Mrs.' => 'Sra.',
        'Ms.' => 'Sta.',
        'Dr.' => 'Dr.'
      ],
      'language' => [
        'ar_AR' => 'Arabic',
        'af_ZA' => 'Afrikáans',
        'az_AZ' => 'Azerbaiyán',
        'be_BY' => 'Bielorruso',
        'bg_BG' => 'Bulgaro',
        'bn_IN' => 'Bengalí',
        'bs_BA' => 'Bosnio',
        'ca_ES' => 'Catalán',
        'cs_CZ' => 'Checo',
        'cy_GB' => 'Galés',
        'da_DK' => 'Danés',
        'de_DE' => 'Alemán',
        'el_GR' => 'Griego',
        'en_GB' => 'Inglés (UK)',
        'es_MX' => 'Español (México)',
        'en_US' => 'Inglés (US)',
        'es_ES' => 'Español (España)',
        'et_EE' => 'Estonio',
        'eu_ES' => 'Vasco',
        'fa_IR' => 'Persa',
        'fi_FI' => 'Finlandés',
        'fo_FO' => 'Feroés',
        'fr_CA' => 'Francés (Canada)',
        'fr_FR' => 'Francés (Francia)',
        'ga_IE' => 'Irlandés',
        'gl_ES' => 'Gallego',
        'gn_PY' => 'Guaraní',
        'he_IL' => 'Hebreo',
        'hi_IN' => 'Hindi',
        'hr_HR' => 'Croata',
        'hu_HU' => 'Hungaro',
        'hy_AM' => 'Armenio',
        'id_ID' => 'Indonesio',
        'is_IS' => 'Islandés',
        'it_IT' => 'Italiano',
        'ja_JP' => 'Japonés',
        'ka_GE' => 'Georgiano',
        'km_KH' => 'Camboyano',
        'ko_KR' => 'Coreano',
        'ku_TR' => 'Kurdo',
        'lt_LT' => 'Lituano',
        'lv_LV' => 'Latón',
        'mk_MK' => 'Macedonio',
        'ml_IN' => 'Malabar',
        'ms_MY' => 'Malayo',
        'nb_NO' => 'Noruego Bokmål',
        'nn_NO' => 'Noruego Nynorsk',
        'ne_NP' => 'Nepalí',
        'nl_NL' => 'Holandés',
        'pa_IN' => 'Punyabí',
        'pl_PL' => 'Polaco',
        'ps_AF' => 'Pastún',
        'pt_BR' => 'Portugués (Brasil)',
        'pt_PT' => 'Portugués (Portugal)',
        'ro_RO' => 'Rumano',
        'ru_RU' => 'Ruso',
        'sk_SK' => 'Eslovaco',
        'sl_SI' => 'Esloveno',
        'sq_AL' => 'Albanés',
        'sr_RS' => 'Serbio',
        'sv_SE' => 'Sueco',
        'sw_KE' => 'Suajili',
        'ta_IN' => 'Tamil',
        'te_IN' => 'Télugu',
        'th_TH' => 'Tailandés',
        'tl_PH' => 'Tagalo',
        'tr_TR' => 'Turco',
        'uk_UA' => 'Ucraniano',
        'ur_PK' => 'Urdu',
        'vi_VN' => 'Vietnamita',
        'zh_CN' => 'Chino Simplificado (China)',
        'zh_HK' => 'Chino Tradicional (Hong Kong)',
        'zh_TW' => 'Chino Traditional (Taiwán)'
      ],
      'dateSearchRanges' => [
        'on' => 'Está en',
        'notOn' => 'No está en',
        'after' => 'Después',
        'before' => 'Antes',
        'between' => 'Entre',
        'today' => 'Hoy',
        'past' => 'Pasado',
        'future' => 'Futuro',
        'currentMonth' => 'Mes Actual',
        'lastMonth' => 'Mes pasado',
        'nextMonth' => 'Siguiente mes',
        'currentQuarter' => 'Trimestre Actual',
        'lastQuarter' => 'Trimestre pasado',
        'currentYear' => 'Año Actual',
        'lastYear' => 'Año pasado',
        'lastSevenDays' => 'Últimos 7 Días',
        'lastXDays' => 'Últimos X Días',
        'nextXDays' => 'Próximos X Días',
        'ever' => 'Nunca',
        'isEmpty' => 'Está Vacío',
        'olderThanXDays' => 'Más de X Días',
        'afterXDays' => 'Después de X días',
        'currentFiscalYear' => 'Año fiscal actual',
        'lastFiscalYear' => 'Último año fiscal',
        'currentFiscalQuarter' => 'Trimestre fiscal actual',
        'lastFiscalQuarter' => 'Último trimestre fiscal'
      ],
      'searchRanges' => [
        'is' => 'Es',
        'isEmpty' => 'Está vacío',
        'isNotEmpty' => 'No Está Vacío',
        'isOneOf' => 'Cualquiera de',
        'isFromTeams' => 'Es del equipo',
        'isNot' => 'No es',
        'isNotOneOf' => 'Ninguno de',
        'anyOf' => 'Cualquiera de',
        'allOf' => 'Todo de',
        'noneOf' => 'Ninguno de',
        'any' => 'Alguno'
      ],
      'varcharSearchRanges' => [
        'equals' => 'Equivale',
        'like' => 'Es como (%)',
        'notLike' => 'No es como (%)',
        'startsWith' => 'Comienza con',
        'endsWith' => 'Termina con',
        'contains' => 'Contiene',
        'notContains' => 'No contiene',
        'isEmpty' => 'Está vacío',
        'isNotEmpty' => 'No Está Vacío',
        'notEquals' => 'No es igual'
      ],
      'intSearchRanges' => [
        'equals' => 'Equivale',
        'notEquals' => 'Diferentes',
        'greaterThan' => 'Mayor que',
        'lessThan' => 'Menor que',
        'greaterThanOrEquals' => 'Mayor o igual que',
        'lessThanOrEquals' => 'Menor o igual que',
        'between' => 'Entre',
        'isEmpty' => 'Está Vacío',
        'isNotEmpty' => 'No está Vacío'
      ],
      'autorefreshInterval' => [
        0 => 'Ninguno',
        '0.5' => '30 segundos',
        1 => '1 minuto',
        2 => '2 minutos',
        5 => '5 minutos',
        10 => '10 minutos'
      ],
      'phoneNumber' => [
        'Mobile' => 'Teléfono móvil',
        'Office' => 'Oficina',
        'Fax' => 'Fax',
        'Home' => 'Hogar',
        'Other' => 'Otro'
      ],
      'saveConflictResolution' => [
        'current' => 'Current',
        'actual' => 'Actual',
        'original' => 'Original'
      ],
      'reminderTypes' => [
        'Popup' => 'Ventana emergente',
        'Email' => 'Correo electrónico'
      ]
    ],
    'sets' => [
      'summernote' => [
        'NOTICE' => 'Usted puede encontrar aquí la traducción: https://github.com/HackerWins/summernote/tree/master/lang',
        'font' => [
          'bold' => 'Negrita',
          'italic' => 'Itálico',
          'underline' => 'Subrayado',
          'strike' => 'Tachado',
          'clear' => 'Quitar Estilo de Fuente',
          'height' => 'Alto de línea',
          'name' => 'Familia de Fuente',
          'size' => 'Tamaño de Fuente'
        ],
        'image' => [
          'image' => 'Visualización',
          'insert' => 'Insertar imagen',
          'resizeFull' => 'Cambiar el tamaño a completo',
          'resizeHalf' => 'Cambiar el tamaño a la mitad',
          'resizeQuarter' => 'Cambiar el tamaño a un cuarto',
          'floatLeft' => 'Flotar Izquierda',
          'floatRight' => 'Flotar Derecha',
          'floatNone' => 'Sin Flotar',
          'dragImageHere' => 'Arrastrar una imagen aquí',
          'selectFromFiles' => 'Seleccionar desde Archivo',
          'url' => 'Url de imagen',
          'remove' => 'Eliminar imagen'
        ],
        'link' => [
          'link' => 'Enlace',
          'insert' => 'Insertar Enlace',
          'unlink' => 'Desenlazar',
          'edit' => 'Editar',
          'textToDisplay' => 'Texto a mostrar',
          'url' => '¿A que URL debería ir este enlace?',
          'openInNewWindow' => 'Abrir en nueva ventana'
        ],
        'video' => [
          'video' => 'Video',
          'videoLink' => 'Enlace al Video',
          'insert' => 'Insertar Video',
          'url' => '¿URL del Video?',
          'providers' => '(YouTube, Vimeo, Vine, Instagram, or DailyMotion)'
        ],
        'table' => [
          'table' => 'Tabla'
        ],
        'hr' => [
          'insert' => 'Insertar regla horizontal'
        ],
        'style' => [
          'style' => 'Estilo',
          'normal' => 'Normal',
          'blockquote' => 'Cita',
          'pre' => 'Código',
          'h1' => 'Cabecera 1',
          'h2' => 'Cabecera 2',
          'h3' => 'Cabecera 3',
          'h4' => 'Cabecera 4',
          'h5' => 'Cabecera 5',
          'h6' => 'Cabecera 6'
        ],
        'lists' => [
          'unordered' => 'Lista sin Ordenar',
          'ordered' => 'Lista Ordenada'
        ],
        'options' => [
          'help' => 'Ayuda',
          'fullscreen' => 'Pantalla Completa',
          'codeview' => 'Ver Código'
        ],
        'paragraph' => [
          'paragraph' => 'Párrafo',
          'outdent' => 'Anular sangría',
          'indent' => 'Sangría',
          'left' => 'Alinear Izquierda',
          'center' => 'Alinear Centro',
          'right' => 'Alinear Derecha',
          'justify' => 'Justificado'
        ],
        'color' => [
          'recent' => 'Color Reciente',
          'more' => 'Mas Colores',
          'background' => 'Color de Fondo',
          'foreground' => 'Color de Fuente',
          'transparent' => 'Transparente',
          'setTransparent' => 'Establecer transparente',
          'reset' => 'Resetear',
          'resetToDefault' => 'Restablecer a (por defecto)'
        ],
        'shortcut' => [
          'shortcuts' => 'Atajos de teclado',
          'close' => 'Cerrar',
          'textFormatting' => 'Formato de texto',
          'action' => 'Acción',
          'paragraphFormatting' => 'Formato de párrafo',
          'documentStyle' => 'Estilo de Documento'
        ],
        'history' => [
          'undo' => 'Deshacer',
          'redo' => 'Rehacer'
        ]
      ]
    ],
    'listViewModes' => [
      'list' => 'List',
      'kanban' => 'Kanban'
    ],
    'themes' => [
      'Dark' => 'Dark',
      'Light' => 'Light',
      'Espo' => 'Espo',
      'EspoRtl' => 'RTL',
      'Sakura' => 'Sakura',
      'Violet' => 'Violet',
      'Hazyblue' => 'Hazyblue',
      'Glass' => 'Glass'
    ],
    'themeNavbars' => [
      'side' => 'Side Navbar',
      'top' => 'Top Navbar'
    ],
    'fieldValidations' => [
      'required' => 'Required',
      'maxCount' => 'Max Count',
      'maxLength' => 'Max Length',
      'pattern' => 'Pattern Matching',
      'emailAddress' => 'Valid Email Address',
      'phoneNumber' => 'Valid Phone Number',
      'array' => 'Array',
      'arrayOfString' => 'Array of Strings',
      'valid' => 'Validity',
      'noEmptyString' => 'No Empty String',
      'max' => 'Max Value',
      'min' => 'Min Value'
    ],
    'fieldValidationExplanations' => [
      'valid' => 'Invalid value.',
      'maxLength' => 'Value length exceeds maximum value.',
      'phone_valid' => 'Phone number is not valid. May be caused by a wrong or empty country code.',
      'url_valid' => 'Invalid URL value.',
      'currency_valid' => 'Invalid amount value.',
      'currency_validCurrency' => 'The currency code value is invalid or not allowed.',
      'varchar_pattern' => 'Likely, the value contains not allowed characters.',
      'email_emailAddress' => 'Invalid email address value.',
      'phone_phoneNumber' => 'Invalid phone number value.',
      'datetimeOptional_valid' => 'Invalid date-time value.',
      'datetime_valid' => 'Invalid date-time value.',
      'date_valid' => 'Invalid date value.',
      'enum_valid' => 'Invalid enum value. The value must be one of defined enum options. An empty value is allowed only if the field has an empty option.',
      'int_valid' => 'Invalid integer number value.',
      'float_valid' => 'Invalid number value.',
      'multiEnum_valid' => 'Invalid multi-enum value. Values must be one of defined field options.'
    ],
    'navbarTabs' => [
      'Business' => 'Business',
      'Marketing' => 'Marketing',
      'Support' => 'Support',
      'CRM' => 'CRM',
      'Activities' => 'Activities'
    ],
    'wysiwygLabels' => [
      'cell' => 'Cell',
      'align' => 'Align',
      'width' => 'Width',
      'height' => 'Height',
      'borderWidth' => 'Border Width',
      'borderColor' => 'Border Color',
      'cellPadding' => 'Cell Padding',
      'backgroundColor' => 'Background Color',
      'verticalAlign' => 'Vertical Align'
    ],
    'wysiwygOptions' => [
      'align' => [
        'left' => 'Left',
        'center' => 'Center',
        'right' => 'Right'
      ],
      'verticalAlign' => [
        'top' => 'Top',
        'middle' => 'Middle',
        'bottom' => 'Bottom'
      ]
    ],
    'detailViewModes' => [
      'detail' => 'Detail'
    ]
  ],
  'GroupEmailFolder' => [
    'links' => [
      'emails' => 'Emails'
    ],
    'labels' => [
      'Create GroupEmailFolder' => 'Create Folder'
    ]
  ],
  'Import' => [
    'labels' => [
      'New import with same params' => 'Nueva importación con los mismos parámetros',
      'Revert Import' => 'Revertir Importación',
      'Return to Import' => 'Regreso a Importar',
      'Run Import' => 'Ejecutar importación',
      'Back' => 'Anterior',
      'Field Mapping' => 'Mapeo de Campos',
      'Default Values' => 'Valores por defecto',
      'Add Field' => 'Añadir Campo',
      'Created' => 'Creado',
      'Updated' => 'Actualizado',
      'Result' => 'Resultado',
      'Show records' => 'Mostrar registros',
      'Remove Duplicates' => 'Eliminar Duplicados',
      'importedCount' => 'Importado (recuento)',
      'duplicateCount' => 'Duplicados (recuento)',
      'updatedCount' => 'Actualizado (recuento)',
      'Create Only' => 'Solo crear',
      'Create and Update' => 'Crear y actualizar',
      'Update Only' => 'Solo actualizar',
      'Update by' => 'Actualizado por',
      'Set as Not Duplicate' => 'Establecer como No Duplicado',
      'File (CSV)' => 'Archivo (CSV)',
      'First Row Value' => 'Valor de la primera fila',
      'Skip' => 'Omitir',
      'Header Row Value' => 'Campo del sistema',
      'Field' => 'Columnas del archivo',
      'What to Import?' => '¿Qué va a importar?',
      'Entity Type' => 'Tipo de entidad',
      'What to do?' => '¿Qué hacer?',
      'Properties' => 'Propiedades',
      'Header Row' => '¿Tiene una fila de Encabezado?',
      'Person Name Format' => 'Formato del nombre de la persona',
      'John Smith' => 'Juan Pérez',
      'Smith John' => 'Pérez Juan',
      'Smith, John' => 'Pérez, Juan',
      'Field Delimiter' => 'Delimitador de campo',
      'Date Format' => 'Formato de fecha',
      'Decimal Mark' => 'Símbolo Decimal',
      'Text Qualifier' => 'Delimitador de texto',
      'Time Format' => 'Formato de hora',
      'Currency' => 'Moneda',
      'Preview' => 'Vista previa',
      'Next' => 'Siguiente',
      'Step 1' => 'Paso 1',
      'Step 2' => 'Paso 2',
      'Double Quote' => 'Comillas dobles',
      'Single Quote' => 'Comillas simples',
      'Imported' => 'Importado',
      'Duplicates' => 'Duplicados',
      'Skip searching for duplicates' => 'Omitir la búsqueda de duplicados',
      'Timezone' => 'Zona horaria',
      'Remove Import Log' => 'Eliminar registro de importación',
      'New Import' => 'Nueva importación',
      'Import Results' => 'Importar resultados',
      'Run Manually' => 'Ejecutar manualmente',
      'Silent Mode' => 'Modo silencioso',
      'Export' => 'Export'
    ],
    'messages' => [
      'importRunning' => 'Import running...',
      'noErrors' => 'No errors',
      'utf8' => 'Debe ser codificado en UTF-8',
      'duplicatesRemoved' => 'Duplicados eliminados',
      'inIdle' => 'Ejecutar en segundo plano (para gran cantidad de datos, vía cron)',
      'revert' => 'Esto eliminará todos los registros importados de forma permanente.',
      'removeDuplicates' => 'Esto eliminará permanentemente todos los registros importados que fueron reconocidos como duplicados.',
      'confirmRevert' => 'Esto eliminará todos los registros importados de forma permanente. ¿Estás seguro?',
      'confirmRemoveDuplicates' => 'Esto eliminará permanentemente todos los registros importados que fueron reconocidos como duplicados. ¿Estás seguro?',
      'confirmRemoveImportLog' => 'Esto eliminará el registro de importación. Se conservarán todos los registros importados. No podrá revertir los resultados de la importación. ¿Está seguro?',
      'removeImportLog' => 'Esto eliminará el registro de importación. Todos los registros importados se mantendrán. Úselo si está seguro de que la importación está bien.'
    ],
    'params' => [
      'phoneNumberCountry' => 'Telephone country code'
    ],
    'fields' => [
      'file' => 'Archivo',
      'entityType' => 'Tipo de entidad',
      'imported' => 'Registros Importados',
      'duplicates' => 'registros Duplicados',
      'updated' => 'registros Actualizados',
      'status' => 'Estado'
    ],
    'links' => [
      'errors' => 'Errors'
    ],
    'options' => [
      'status' => [
        'Failed' => 'Falló',
        'Standby' => 'Apoyar',
        'Pending' => 'Pendiente',
        'In Process' => 'En proceso',
        'Complete' => 'Completo'
      ],
      'personNameFormat' => [
        'f l' => 'Primero último',
        'l f' => 'Último primero',
        'f m l' => 'Primero Segundo Nombre Apellido',
        'l f m' => 'Último primero medio',
        'l, f' => 'Último primero'
      ]
    ],
    'strings' => [
      'commandToRun' => 'Comando para ejecutar (desde CLI)',
      'saveAsDefault' => 'Guardar por defecto'
    ],
    'tooltips' => [
      'manualMode' => 'Si está marcado, deberá ejecutar la importación manualmente desde CLI. El comando se mostrará después de configurar la importación.',
      'silentMode' => 'Se omitirá la mayoría de los scripts posteriores a guardar, no se crearán notas de transmisión. La importación se ejecutará más rápido.'
    ]
  ],
  'ImportError' => [
    'fields' => [
      'type' => 'Type',
      'validationFailures' => 'Validation Failures',
      'import' => 'Import',
      'rowIndex' => 'Row Index',
      'exportRowIndex' => 'Export Row Index',
      'lineNumber' => 'Line Number',
      'exportLineNumber' => 'Export Line Number',
      'row' => 'Row',
      'entityType' => 'Entity Type'
    ],
    'options' => [
      'type' => [
        'Validation' => 'Validation',
        'Access' => 'Access',
        'Not-Found' => 'Not-Found'
      ]
    ],
    'tooltips' => [
      'lineNumber' => 'A line number in the original CSV.',
      'exportLineNumber' => 'A line number in the export CSV.'
    ]
  ],
  'InboundEmail' => [
    'fields' => [
      'name' => 'Nombre',
      'emailAddress' => 'Dirección de correo electrónico',
      'team' => 'Equipo objetivo',
      'status' => 'Estado',
      'assignToUser' => 'Asignar al usuario',
      'host' => 'Servidor',
      'username' => 'Nombre de usuario',
      'password' => 'Contraseña',
      'port' => 'Puerto',
      'monitoredFolders' => 'Carpetas sincronizadas',
      'trashFolder' => 'Carpeta de papelera',
      'security' => 'Seguridad',
      'createCase' => 'Crear ticket',
      'reply' => 'Respuesta automática',
      'caseDistribution' => 'Distribución de tickets',
      'replyEmailTemplate' => 'Plantilla de respuesta de correo',
      'replyFromAddress' => 'Responder de (dirección)',
      'replyToAddress' => 'Responder a (dirección)',
      'replyFromName' => 'Respuesta de (nombre):',
      'targetUserPosition' => 'Asigna a usuarios por puesto',
      'fetchSince' => 'Traer correos desde',
      'addAllTeamUsers' => 'Para todos los usuarios del equipo',
      'teams' => 'Equipos',
      'sentFolder' => 'Carpeta de enviados',
      'storeSentEmails' => 'Almacenar correos enviados',
      'keepFetchedEmailsUnread' => 'Mantenga los correos electrónicos recuperados como no leídos',
      'connectedAt' => 'Connected At',
      'excludeFromReply' => 'Exclude from Reply',
      'useImap' => 'Obtener correos electrónicos',
      'useSmtp' => 'Usar SMTP',
      'smtpHost' => 'Servidor SMTP',
      'smtpPort' => 'Puerto SMTP',
      'smtpAuth' => 'Autentificación SMTP',
      'smtpSecurity' => 'Seguridad SMTP',
      'smtpAuthMechanism' => 'Mecanismo de autenticación SMTP',
      'smtpUsername' => 'Usuario SMTP',
      'smtpPassword' => 'Contraseña SMTP',
      'fromName' => 'De (nombre):',
      'smtpIsShared' => 'SMTP ¿Es compartido?',
      'smtpIsForMassEmail' => 'SMTP es para envíos masivos',
      'groupEmailFolder' => 'Group Email Folder',
      'isSystem' => 'Is System'
    ],
    'tooltips' => [
      'isSystem' => 'Is the system email account.',
      'useSmtp' => 'La capacidad de enviar correos electrónicos.',
      'reply' => 'Notifique a los remitentes de correo que han recibido sus mensajes.

Solo un correo será enviado a un destinatario particular durante un período de tiempo para evitar bucles.',
      'createCase' => 'Automaticamente crear un ticket de los correos entrantes.',
      'replyToAddress' => 'Especifique la dirección de correo de este buzón para hacer que las respuestas vegan aquí.',
      'caseDistribution' => '¿Cómo serán asignados a los tickets? Asignados directamente a un usuario o al equipo.',
      'assignToUser' => 'Los tickets serán asignados al usuario:',
      'team' => 'Los tickets serán asignados al siguiente equipo:',
      'teams' => 'Los correos serán asignados a estos equipos:',
      'targetUserPosition' => 'Los usuarios con los puestos especificados recibirán los tickets.',
      'addAllTeamUsers' => 'Los correos aparecerán en la bandeja de entrada de todos los usuarios de los equipos especificados.',
      'monitoredFolders' => 'Las carpetas deben estar separadas por comas.',
      'smtpIsShared' => 'Si se marca, entonces los usuarios podrán enviar correos usando este SMTP. La disponibilidad está controlada por Roles a través de los permisos de la cuenta de correo grupal.',
      'smtpIsForMassEmail' => 'Si está marcado, SMTP estará disponible para correo masivo.',
      'storeSentEmails' => 'Los correos electrónicos enviados se almacenarán en el servidor IMAP.',
      'groupEmailFolder' => 'Put incoming emails in a group folder.',
      'excludeFromReply' => 'When replying on emails sent to this account\'s email address, its email address won\'t be added to CC.

Note that by enabling this parameter, the email address of this account will be exposed to users who have access to send Emails.'
    ],
    'links' => [
      'filters' => 'Filtros',
      'emails' => 'Correos',
      'assignToUser' => 'Asignar al usuario',
      'groupEmailFolder' => 'Group Email Folder'
    ],
    'options' => [
      'status' => [
        'Active' => 'Activo',
        'Inactive' => 'Inactivo'
      ],
      'caseDistribution' => [
        '' => 'Ninguno',
        'Direct-Assignment' => 'Asignación directa',
        'Round-Robin' => 'Todos contra todos',
        'Least-Busy' => 'Menos ocupado'
      ],
      'smtpAuthMechanism' => [
        'plain' => 'PLAIN',
        'login' => 'Entrar',
        'crammd5' => 'CRAM-MD5'
      ]
    ],
    'labels' => [
      'Create InboundEmail' => 'Crear cuenta grupal',
      'IMAP' => 'IMAP',
      'Actions' => 'Acciones',
      'Main' => 'Principal'
    ],
    'messages' => [
      'couldNotConnectToImap' => 'No se pudo conectar con el servidor IMAP',
      'imapNotConnected' => 'Could not connect to group [IMAP account](#InboundEmail/view/{id}).'
    ]
  ],
  'Integration' => [
    'fields' => [
      'enabled' => 'Activado',
      'clientId' => 'ID Cliente',
      'clientSecret' => 'Secreto del cliente',
      'redirectUri' => 'Redireccionar URI',
      'apiKey' => 'Clave de API'
    ],
    'titles' => [
      'GoogleMaps' => 'Google Maps'
    ],
    'messages' => [
      'selectIntegration' => 'Seleccionar una integración en menú',
      'noIntegrations' => 'No hay integraciones disponibles'
    ],
    'help' => [
      'Google' => '**Obtenga las credenciales de OAuth 2.0 de la Consola de desarrolladores de Google.**

Visite [Google Developers Console](https://console.developers.google.com/project) para obtener las credenciales de OAuth 2.0, como un ID de cliente y un secreto de cliente que son conocidos tanto por Google como por la aplicación EspoCRM.',
      'GoogleMaps' => 'Obtener Clave de API [aquí](https://developers.google.com/maps/documentation/javascript/get-api-key).'
    ]
  ],
  'Job' => [
    'fields' => [
      'status' => 'Estado',
      'executeTime' => 'Ejecutar a',
      'executedAt' => 'Ejecutado en',
      'startedAt' => 'Empezó a las',
      'attempts' => 'Intentos restantes',
      'failedAttempts' => 'Intentos Fallidos',
      'serviceName' => 'Servicio',
      'method' => 'Método',
      'methodName' => 'Método',
      'scheduledJob' => 'Tarea Programada',
      'scheduledJobJob' => 'Nombre de trabajo programado',
      'data' => 'Datos',
      'targetType' => 'Tipo de objetivo',
      'targetId' => 'ID Objetivo',
      'number' => 'Numero',
      'queue' => 'Cola',
      'group' => 'Group',
      'className' => 'Class Name',
      'targetGroup' => 'Target Group',
      'job' => 'Trabajo'
    ],
    'options' => [
      'status' => [
        'Pending' => 'Pendiente',
        'Success' => 'Exitoso',
        'Running' => 'Corriendo',
        'Failed' => 'Falló'
      ]
    ]
  ],
  'LayoutManager' => [
    'fields' => [
      'width' => 'Ancho (%)',
      'link' => 'Enlace',
      'notSortable' => 'No ordenable',
      'align' => 'Alinear',
      'panelName' => 'Nombre del Panel',
      'style' => 'Estilo',
      'sticked' => 'Pegado',
      'isMuted' => 'Muted color',
      'isLarge' => 'Tamaño de fuente grande',
      'hidden' => 'Oculto',
      'noLabel' => 'No Label',
      'dynamicLogicVisible' => 'Condiciones que hacen visible el panel',
      'dynamicLogicStyled' => 'Conditions making style applied',
      'tabLabel' => 'Tab Label',
      'tabBreak' => 'Tab-Break',
      'noteText' => 'Note Text',
      'noteStyle' => 'Note Style'
    ],
    'options' => [
      'align' => [
        'left' => 'Izquierda',
        'right' => 'Derecha'
      ],
      'style' => [
        'default' => 'Borrador',
        'success' => 'Exito',
        'danger' => 'Peligro',
        'info' => 'Información',
        'warning' => 'Advertencia',
        'primary' => 'Principal'
      ]
    ],
    'labels' => [
      'New panel' => 'Nuevo panel',
      'Layout' => 'Diseño'
    ],
    'messages' => [
      'alreadyExists' => 'Layout `{name}` already exists.',
      'createInfo' => 'Custom list layouts can be used by relationship panels.',
      'cantBeEmpty' => 'Layout can\'t be empty.',
      'fieldsIncompatible' => 'Fields can\'t be on the layout together: {fields}.'
    ],
    'tooltips' => [
      'noteText' => 'A text to be displayed in the panel. Markdown is supported.',
      'tabBreak' => 'A separate tab for the panel and all following panels until the next tab-break.',
      'noLabel' => 'Don\'t display a column label in the header.',
      'notSortable' => 'Disables the ability to sort by the column.',
      'width' => 'A column width. It\'s recommended to have one column without specified width, usually it should be the *Name* field.',
      'sticked' => 'The panel will be sticked to the panel above. No gap between panels.',
      'hiddenPanel' => 'Necesita hacer clic en "mostrar más" para ver el panel.',
      'panelStyle' => 'A color of the panel.',
      'dynamicLogicVisible' => 'If set, the panel will be hidden unless the condition is met.',
      'dynamicLogicStyled' => 'A color will be applied if a specific condition is met . The color is defined by the *Style* parameter.',
      'link' => 'Si se marca, se mostrará un valor de campo como un enlace que apunta a la vista detallada del registro. Por lo general, se usa para los campos *Name*.'
    ]
  ],
  'LayoutSet' => [
    'fields' => [
      'layoutList' => 'Diseños'
    ],
    'labels' => [
      'Create LayoutSet' => 'Crear conjunto de diseño',
      'Edit Layouts' => 'Editar diseños'
    ],
    'tooltips' => []
  ],
  'LeadCapture' => [
    'fields' => [
      'name' => 'Nombre',
      'campaign' => 'Campaña',
      'isActive' => 'Está activo',
      'subscribeToTargetList' => 'Suscríbase a la lista de objetivos',
      'subscribeContactToTargetList' => 'Suscribir contacto si existe',
      'targetList' => 'Lista de objetivos',
      'fieldList' => 'Campos de carga útil',
      'optInConfirmation' => 'Doble confirmación de suscripción',
      'optInConfirmationEmailTemplate' => 'Plantilla de email de cofirmación de suscripción',
      'optInConfirmationLifetime' => 'Tiempo de vida del enlace de confirmación de suscripción (horas)',
      'optInConfirmationSuccessMessage' => 'Texto para mostrar después de la confirmación de correo electrónico',
      'leadSource' => 'Toma de contacto del posible cliente',
      'apiKey' => 'Clave de API',
      'targetTeam' => 'Equipo objetivo',
      'exampleRequestMethod' => 'Método',
      'exampleRequestUrl' => 'URL',
      'exampleRequestPayload' => 'Carga útil',
      'exampleRequestHeaders' => 'Headers',
      'createLeadBeforeOptInConfirmation' => 'Crear cliente potencial antes de la confirmación',
      'skipOptInConfirmationIfSubscribed' => 'Omitir confirmación si el cliente potencial ya está en la lista de objetivos',
      'smtpAccount' => 'Cuenta SMTP',
      'inboundEmail' => 'Cuenta de correo electrónico grupal',
      'duplicateCheck' => 'Duplicar verificación',
      'phoneNumberCountry' => 'Telephone country code'
    ],
    'links' => [
      'targetList' => 'Lista de objetivos',
      'campaign' => 'Campaña',
      'optInConfirmationEmailTemplate' => 'Plantilla de email de cofirmación de suscripción',
      'targetTeam' => 'Equipo objetivo',
      'inboundEmail' => 'Cuenta de correo electrónico grupal',
      'logRecords' => 'Registro'
    ],
    'labels' => [
      'Create LeadCapture' => 'Crear punto de entrada',
      'Generate New API Key' => 'Generar una nueva clave de API',
      'Request' => 'Solicitud',
      'Confirm Opt-In' => 'Confirmar suscripción'
    ],
    'messages' => [
      'generateApiKey' => 'Crear nueva clave de API',
      'optInConfirmationExpired' => 'El enlace de confirmación de suscripción ha caducado.',
      'optInIsConfirmed' => 'Correo electrónico está confirmado'
    ],
    'tooltips' => [
      'optInConfirmationSuccessMessage' => 'Markdown es soportado'
    ]
  ],
  'LeadCaptureLogRecord' => [
    'fields' => [
      'number' => 'Número',
      'data' => 'Datos',
      'target' => 'Objetivo',
      'leadCapture' => 'Captura de clientes potenciales',
      'createdAt' => 'Entró en',
      'isCreated' => '¿Se creó el cliente potencial?'
    ],
    'links' => [
      'leadCapture' => 'Captura de clientes potenciales',
      'target' => 'Objetivo'
    ]
  ],
  'MassAction' => [
    'fields' => [
      'status' => 'Status',
      'processedCount' => 'Processed Count'
    ],
    'options' => [
      'status' => [
        'Pending' => 'Pending',
        'Running' => 'Running',
        'Success' => 'Success',
        'Failed' => 'Failed'
      ]
    ],
    'messages' => [
      'infoText' => 'The mass action is being processed in idle by cron. It can take some time to finish. Closing this modal dialog won\'t affect the execution process.'
    ]
  ],
  'Note' => [
    'fields' => [
      'post' => 'Entrada',
      'attachments' => 'Adjuntos',
      'targetType' => 'Objetivo',
      'teams' => 'Equipos',
      'users' => 'Usuarios',
      'portals' => 'Portales',
      'type' => 'Tipo',
      'isGlobal' => 'Es global',
      'isInternal' => 'Es Interno (para usuarios internos)',
      'isPinned' => 'Is Pinned',
      'related' => 'Relacionado',
      'createdByGender' => 'Creado por género',
      'data' => 'Datos',
      'number' => 'Número'
    ],
    'filters' => [
      'all' => 'Todos',
      'posts' => 'Entradas',
      'updates' => 'Actualizaciones',
      'activity' => 'Activity'
    ],
    'options' => [
      'targetType' => [
        'self' => 'Para mí',
        'users' => 'Para determinado/s usuario/s',
        'teams' => 'Para determinado/s equipo/s',
        'all' => 'Para todos los usuarios',
        'portals' => 'Para los usuarios del portal'
      ],
      'type' => [
        'Post' => 'Entrada',
        'Create' => 'Create',
        'CreateRelated' => 'Create Related',
        'Update' => 'Update',
        'Status' => 'Status',
        'Assign' => 'Assign',
        'Relate' => 'Relate',
        'Unrelate' => 'Unrelate',
        'EmailReceived' => 'Email Received',
        'EmailSent' => 'Email Sent'
      ]
    ],
    'labels' => [
      'View Posts' => 'View Posts',
      'View Activity' => 'View Activity',
      'Pin' => 'Pin',
      'Unpin' => 'Unpin',
      'Pinned' => 'Pinned'
    ],
    'messages' => [
      'writeMessage' => 'Escriba su mensaje aquí',
      'pinnedMaxCountExceeded' => 'Cannot pin more notes. Max allowed number is {count}.'
    ],
    'links' => [
      'portals' => 'Portals',
      'attachments' => 'Attachments',
      'superParent' => 'Super padre',
      'related' => 'Relacionado'
    ]
  ],
  'PhoneNumber' => [
    'fields' => [
      'type' => 'Escribe',
      'optOut' => 'Opted Out',
      'invalid' => 'Inválido',
      'numeric' => 'Numeric Value'
    ],
    'presetFilters' => [
      'orphan' => 'Huérfano'
    ]
  ],
  'Portal' => [
    'fields' => [
      'name' => 'Nombre',
      'logo' => 'Logotipo',
      'url' => 'URL',
      'portalRoles' => 'Roles',
      'isActive' => 'Está activo',
      'isDefault' => 'Portal por defecto',
      'tabList' => 'Lista de pestañas',
      'quickCreateList' => 'Lista de creación rápida',
      'companyLogo' => 'Logotipo',
      'theme' => 'Tema',
      'language' => 'Idioma',
      'dashboardLayout' => 'Diseño del escritorio',
      'dateFormat' => 'Formato de fecha',
      'timeFormat' => 'Formato de hora',
      'timeZone' => 'Zona horaria',
      'weekStart' => 'Primer día de la semana',
      'defaultCurrency' => 'Moneda por defecto',
      'layoutSet' => 'Conjunto de diseño',
      'authenticationProvider' => 'Authentication Provider',
      'customUrl' => 'URL personalizada',
      'customId' => 'ID personalizado',
      'authTokenLifetime' => 'Auth Token Lifetime (hours)',
      'authTokenMaxIdleTime' => 'Auth Token Max Idle Time (hours)'
    ],
    'links' => [
      'users' => 'Usuarios',
      'portalRoles' => 'Roles',
      'layoutSet' => 'Conjunto de diseño',
      'authenticationProvider' => 'Authentication Provider',
      'notes' => 'Notas',
      'articles' => 'Artículos de la base de conocimiento'
    ],
    'tooltips' => [
      'layoutSet' => 'Proporciona la capacidad de tener diseños que difieran de los estándar.',
      'portalRoles' => 'Los roles del portal indicados se aplicarán a todos los usuarios de este portal.'
    ],
    'labels' => [
      'Create Portal' => 'Crear portal',
      'User Interface' => 'Interfaz del Usuario',
      'General' => 'General',
      'Settings' => 'Ajustes'
    ]
  ],
  'PortalRole' => [
    'fields' => [
      'exportPermission' => 'Permisos de exportación',
      'massUpdatePermission' => 'Permiso de actualización masiva',
      'data' => 'Data',
      'fieldData' => 'Field Data'
    ],
    'links' => [
      'users' => 'Usuarios'
    ],
    'labels' => [
      'Access' => 'Acceder',
      'Create PortalRole' => 'Crear rol del portal',
      'Scope Level' => 'Nivel de acceso a entidades',
      'Field Level' => 'Nivel de acceso a campos'
    ],
    'tooltips' => [
      'exportPermission' => 'Define si los usuarios del portal tienen la capacidad de exportar registros.',
      'massUpdatePermission' => 'Define si los usuarios del portal tienen la capacidad de realizar una actualización masiva de registros.'
    ]
  ],
  'PortalUser' => [
    'labels' => [
      'Create PortalUser' => 'Crear usuario del portal'
    ]
  ],
  'Preferences' => [
    'fields' => [
      'dateFormat' => 'Formato de fecha',
      'timeFormat' => 'Formato de hora',
      'timeZone' => 'Zona horaria',
      'weekStart' => 'Primer día de la semana',
      'thousandSeparator' => 'Separador de miles',
      'decimalMark' => 'Separador decimal',
      'defaultCurrency' => 'Moneda por defecto',
      'currencyList' => 'Lista de monedas',
      'language' => 'Idioma',
      'exportDelimiter' => 'Separador de campos',
      'receiveAssignmentEmailNotifications' => 'Recibir notificaciones por correo electrónico al ser asignado',
      'receiveMentionEmailNotifications' => 'Notificaciones por correo electrónico acerca de menciones en los mensajes',
      'receiveStreamEmailNotifications' => 'Notificaciones por correo electrónico sobre los mensajes y actualizaciones de estado',
      'assignmentNotificationsIgnoreEntityTypeList' => 'Asignación de notificaciones del sistema',
      'assignmentEmailNotificationsIgnoreEntityTypeList' => 'Notificaciones de asignación de correo electrónico',
      'autoFollowEntityTypeList' => 'Seguir automaticamente (global)',
      'signature' => 'Firma de correo',
      'dashboardTabList' => 'Lista de pestañas',
      'defaultReminders' => 'Recordatorios por defecto',
      'defaultRemindersTask' => 'Default Reminders for Tasks',
      'theme' => 'Tema',
      'useCustomTabList' => 'Lista de pestañas personalizadas',
      'addCustomTabs' => 'Add Custom Tabs',
      'tabList' => 'Lista de pestañas',
      'emailReplyToAllByDefault' => 'Correo: responder a todos por defecto',
      'dashboardLayout' => 'Diseño del escritorio',
      'dashboardLocked' => 'Lock Dashboard',
      'emailReplyForceHtml' => 'Correo: responder en formato HTML',
      'doNotFillAssignedUserIfNotRequired' => 'No precompletar usuario asignado en la creación de registros',
      'followEntityOnStreamPost' => 'Seguimiento automático después de publicar en la historia',
      'followCreatedEntities' => 'Seguimiento automático de registros creados',
      'followCreatedEntityTypeList' => 'Seguimiento automático de registros creados de tipos de entidades específicos',
      'emailUseExternalClient' => 'Use un cliente de correo electrónico externo',
      'textSearchStoringDisabled' => 'Disable text filter storing',
      'calendarSlotDuration' => 'Calendar Slot Duration',
      'calendarScrollHour' => 'Calendar Scroll to Hour',
      'smtpServer' => 'Servidor',
      'smtpPort' => 'Puerto',
      'smtpAuth' => '¿Requiere autenticación?',
      'smtpSecurity' => 'Seguridad',
      'smtpUsername' => 'Nombre de usuario',
      'emailAddress' => 'Correo electrónico',
      'smtpPassword' => 'Contraseña',
      'smtpEmailAddress' => 'Correo electrónico',
      'scopeColorsDisabled' => 'Deshabilitar color de los ámbitos',
      'tabColorsDisabled' => 'Deshabilitar colores de pestañas'
    ],
    'links' => [],
    'options' => [
      'weekStart' => [
        0 => 'Domingo',
        1 => 'Lunes'
      ]
    ],
    'labels' => [
      'Notifications' => 'Notificaciones',
      'User Interface' => 'Interfaz de usuario',
      'Misc' => 'Misceláneos',
      'Locale' => 'Localización',
      'Reset Dashboard to Default' => 'Reiniciar al escritorio por defecto'
    ],
    'tooltips' => [
      'addCustomTabs' => 'If checked, custom tabs will be appended to default tabs. Otherwise, custom tabs will be used instead of default tabs.',
      'autoFollowEntityTypeList' => 'Siguirá automáticamente todos los registros nuevos (creados por cualquier usuario) de los tipos de entidad seleccionados. Para poder ver información en la historia y recibir notificaciones sobre todos los registros en el sistema.',
      'doNotFillAssignedUserIfNotRequired' => 'Cuando cree un registro, el usuario asignado no se completará con su propio usuario a menos que el campo sea obligatorio.',
      'followCreatedEntities' => 'Al crear nuevos registros, se seguirán automáticamente incluso si se asignan a otro usuario.',
      'followCreatedEntityTypeList' => 'Al crear nuevos registros de los tipos de entidades seleccionados, se seguirán automáticamente incluso si se asignan a otro usuario.'
    ],
    'tabFields' => [
      'label' => 'Label',
      'iconClass' => 'Icon',
      'color' => 'Color'
    ]
  ],
  'Role' => [
    'fields' => [
      'name' => 'Nombre',
      'roles' => 'Roles',
      'assignmentPermission' => 'Asignación de permisos',
      'userPermission' => 'Permisos de Usuario',
      'messagePermission' => 'Message Permission',
      'portalPermission' => 'Permisos del portal',
      'groupEmailAccountPermission' => 'Permiso de la cuenta de correo grupal',
      'exportPermission' => 'Permisos de exportación',
      'massUpdatePermission' => 'Permiso de actualización masiva',
      'followerManagementPermission' => 'Follower Management Permission',
      'dataPrivacyPermission' => 'Permiso de privacidad de datos',
      'auditPermission' => 'Audit Permission',
      'mentionPermission' => 'Mention Permission',
      'data' => 'Data',
      'fieldData' => 'Field Data'
    ],
    'links' => [
      'users' => 'Usuarios',
      'teams' => 'Equipos'
    ],
    'tooltips' => [
      'messagePermission' => 'Allows to send messages to other users.

* all – can send to all
* team – can send only to teammates
* no – cannot send',
      'assignmentPermission' => 'Permite restringir la capacidad de los usuarios para que asignen registros y publicaciones a otros usuarios.

todo - sin restricción

equipo - puede asignar a usuarios de su propio equipo

no - solo puede asignarse a sí mismo',
      'userPermission' => 'Permite restringir la capacidad de los usuarios para ver tareas, calendarios y la historia de otros usuarios.

todo - pueden ver todo

equipo - pueden ver las actividades de su equipo

no - solo las propias',
      'portalPermission' => 'Define un acceso a la información del portal, la capacidad de publicar mensajes a los usuarios del portal.
',
      'groupEmailAccountPermission' => 'Define el acceso a las cuentas de correo grupales, la capacidad de enviar correos a través del SMTP grupal.',
      'exportPermission' => 'Define si los usuarios tienen la capacidad de exportar registros.',
      'massUpdatePermission' => 'Define si los usuarios tienen la capacidad de realizar actualizaciones masivas de registros.',
      'followerManagementPermission' => 'Allows to manage followers of specific records.',
      'dataPrivacyPermission' => 'Permite ver y borrar datos personales.',
      'auditPermission' => 'Allows to view the audit log.',
      'mentionPermission' => 'Allows to mention other users in the Stream.

* all – can mention all
* team – can mention only teammates
* no – cannot mention'
    ],
    'labels' => [
      'Access' => 'Acceso',
      'Create Role' => 'Crear rol',
      'Scope Level' => 'Nivel de acceso a entidades',
      'Field Level' => 'Nivel de acceso a campos'
    ],
    'options' => [
      'accessList' => [
        'not-set' => 'sin establecer',
        'enabled' => 'activado',
        'disabled' => 'desactivado'
      ],
      'levelList' => [
        'all' => 'Todos',
        'team' => 'Equipo',
        'account' => 'Cuenta',
        'contact' => 'Contacto',
        'own' => 'Propio',
        'no' => 'No',
        'yes' => 'Si',
        'not-set' => 'Sin establecer'
      ]
    ],
    'actions' => [
      'read' => 'Leer',
      'edit' => 'Editar',
      'delete' => 'Borrar',
      'stream' => 'Historia',
      'create' => 'Crear'
    ],
    'messages' => [
      'changesAfterClearCache' => 'Todos los cambios en el control de acceso serán aplicacados después de limpiar la caché'
    ]
  ],
  'ScheduledJob' => [
    'fields' => [
      'name' => 'Nombre',
      'status' => 'Estado',
      'job' => 'Trabajo',
      'scheduling' => 'Programación (notación CRONTab)'
    ],
    'links' => [
      'log' => 'Registro'
    ],
    'labels' => [
      'As often as possible' => 'Tan seguido como sea posible',
      'Create ScheduledJob' => 'Crear tarea programada'
    ],
    'options' => [
      'job' => [
        'Cleanup' => 'Limpiar',
        'CheckInboundEmails' => 'Comprobar cuentas de correo grupales',
        'CheckEmailAccounts' => 'Comprobar cuentas de correo personales',
        'SendEmailReminders' => 'Enviar Recordatorios por Email',
        'AuthTokenControl' => 'Control del Token de Autenticación',
        'SendEmailNotifications' => 'Enviar notificaciones por correo electrónico',
        'CheckNewVersion' => 'Verificar nueva versión',
        'ProcessWebhookQueue' => 'Procesar cola de webhook',
        'ProcessMassEmail' => 'Enviar correo masivo',
        'ControlKnowledgeBaseArticleStatus' => 'Controlar estado de los artículos de la base de conocimiento'
      ],
      'cronSetup' => [
        'linux' => 'Nota: añada esta línea al archivo crontab para que EspoCRM pueda ejecutar las tareas programadas:',
        'mac' => 'Nota: añada esta línea al archivo crontab para que EspoCRM pueda ejecutar las tareas programadas:',
        'windows' => 'Nota: Crear un archivo por lotes con los siguientes comandos para ejecutar tareas programadas de EspoCRM usando tareas programadas de Windows:',
        'default' => 'Nota: Agregar este comando a Cron Job (Tarea Programada):'
      ],
      'status' => [
        'Active' => 'Activo',
        'Inactive' => 'Inactivo'
      ]
    ],
    'tooltips' => [
      'scheduling' => 'Notación crontab. Define la frecuencia de ejecución de trabajos.

`* / 5 * * * *` - cada 5 minutos

`0 * / 2 * * *` - cada 2 horas

`30 1 * * *` - a las 01:30 una vez al día

`0 0 1 * *` - el primer día del mes'
    ]
  ],
  'ScheduledJobLogRecord' => [
    'fields' => [
      'status' => 'Estado',
      'executionTime' => 'Fecha de ejecución',
      'target' => 'Objetivo'
    ]
  ],
  'Settings' => [
    'fields' => [
      'useCache' => 'Usar caché',
      'dateFormat' => 'Formato de fecha',
      'timeFormat' => 'Formato de hora',
      'timeZone' => 'Zona horaria',
      'weekStart' => 'Primer día de la semana',
      'thousandSeparator' => 'Separador de miles',
      'decimalMark' => 'Separador decimal',
      'defaultCurrency' => 'Moneda por defecto',
      'baseCurrency' => 'Moneda Base',
      'currencyRates' => 'Tipos de cambio',
      'currencyList' => 'Lista de monedas',
      'language' => 'Idioma',
      'companyLogo' => 'Logo de la empresa',
      'smsProvider' => 'SMS Provider',
      'outboundSmsFromNumber' => 'SMS From Number',
      'smtpServer' => 'Servidor',
      'smtpPort' => 'Puerto',
      'smtpAuth' => '¿Requiere autenticación?',
      'smtpSecurity' => 'Seguridad',
      'smtpUsername' => 'Nombre de usuario',
      'emailAddress' => 'Correo electrónico',
      'smtpPassword' => 'Contraseña',
      'outboundEmailFromName' => 'De (nombre):',
      'outboundEmailFromAddress' => 'De (email)',
      'outboundEmailIsShared' => '¿Es compartido?',
      'emailAddressLookupEntityTypeList' => 'Ámbitos de búsqueda de direcciones de correo electrónico',
      'emailAddressSelectEntityTypeList' => 'Email address select scopes',
      'recordsPerPage' => 'Registros por página',
      'recordsPerPageSmall' => 'Registros por página (pequeño)',
      'recordsPerPageSelect' => 'Records Per Page (Select)',
      'recordsPerPageKanban' => 'Records Per Page (Kanban)',
      'tabList' => 'Lista de pestañas',
      'quickCreateList' => 'Lista de creación rápida',
      'exportDelimiter' => 'Separador de campos',
      'globalSearchEntityList' => 'Búsqueda Global: Lista de entidades',
      'authenticationMethod' => 'Método de autenticación',
      'ldapHost' => 'Servidor',
      'ldapPort' => 'Puerto',
      'ldapAuth' => '¿Requiere autenticación?',
      'ldapUsername' => 'Nombre de usuario',
      'ldapPassword' => 'Contraseña',
      'ldapBindRequiresDn' => 'Bind Necesita Nd (Nombre Dominio)',
      'ldapBaseDn' => 'ND Base',
      'ldapAccountCanonicalForm' => 'Forma canónica de la cuenta',
      'ldapAccountDomainName' => 'Nombre de Dominio de la Cuenta',
      'ldapTryUsernameSplit' => 'Intentar dividir el nombre de Usuario',
      'ldapPortalUserLdapAuth' => 'Use la autenticación LDAP para usuarios del portal',
      'ldapCreateEspoUser' => 'Crear usuario en EspoCRM',
      'ldapSecurity' => 'Seguridad',
      'ldapUserLoginFilter' => 'Usar Filtro en el Login',
      'ldapAccountDomainNameShort' => 'Nombre Dominio Corto para la Cuenta',
      'ldapOptReferrals' => 'Referencias Opt',
      'ldapUserNameAttribute' => 'Atributo de nombre de usuario',
      'ldapUserObjectClass' => 'Usuario ObjectClass',
      'ldapUserTitleAttribute' => 'Atributo del usuario Título',
      'ldapUserFirstNameAttribute' => 'Nombre de usuario Atributo',
      'ldapUserLastNameAttribute' => 'Apellido de usuario Atributo',
      'ldapUserEmailAddressAttribute' => 'Dirección de correo electrónico del usuario atributo',
      'ldapUserTeams' => 'Los equipos de los usuarios',
      'ldapUserDefaultTeam' => 'Equipo de usuario por defecto',
      'ldapUserPhoneNumberAttribute' => 'Número de teléfono del usuario Atributo',
      'ldapPortalUserPortals' => 'Portales predeterminados para un usuario del portal',
      'ldapPortalUserRoles' => 'Roles predeterminados para un usuario del portal',
      'exportDisabled' => 'Desactivar exportar (Solo estará permitido para el administrador)',
      'assignmentNotificationsEntityList' => 'Estas entidades notificarán al usuario cuando le sean asignadas',
      'assignmentEmailNotifications' => 'Se enviará un correo cuando reciba una asignación',
      'assignmentEmailNotificationsEntityList' => 'Entidades a notificar',
      'streamEmailNotifications' => 'Se enviará un correo sobre las actualizaciones en la historia para los usuarios internos',
      'portalStreamEmailNotifications' => 'Se enviará un correo sobre actualizaciones en la historia a los usuarios del portal',
      'streamEmailNotificationsEntityList' => 'Se notificará por correo en las siguientes entidades',
      'streamEmailNotificationsTypeList' => 'Qué se va a notificar',
      'emailNotificationsDelay' => 'Retraso de las notificaciones por correo electrónico (en segundos)',
      'b2cMode' => 'Modo B2C',
      'avatarsDisabled' => 'Deshabilitar avatares',
      'followCreatedEntities' => 'Seguir los registros creados',
      'displayListViewRecordCount' => 'Mostrar totales (en la vista de lista)',
      'theme' => 'Tema',
      'userThemesDisabled' => 'Deshabilitar temas de usuarios',
      'attachmentUploadMaxSize' => 'Upload Max Size (Mb)',
      'attachmentUploadChunkSize' => 'Upload Chunk Size (Mb)',
      'emailMessageMaxSize' => 'Tamaño máximo de los correos entrantes (Mb)',
      'massEmailMaxPerHourCount' => 'Cantidad máxima de correos enviados por hora',
      'massEmailMaxPerBatchCount' => 'Max number of emails sent per batch',
      'personalEmailMaxPortionSize' => 'Cantidad máxima de correos personales que se recuperarán cada vez',
      'inboundEmailMaxPortionSize' => 'Cantidad máxima de correos grupales que se recuperarán cada vez',
      'maxEmailAccountCount' => 'Cantidad máxima de cuentas personales que se pueden crear por usuario',
      'authTokenLifetime' => 'Vida del token de autenticación (horas)',
      'authTokenMaxIdleTime' => 'Máximo tiempo de inactividad del token de autenticación (horas)',
      'dashboardLayout' => 'Diseño del escritorio (por defecto)',
      'siteUrl' => 'URL del sitio',
      'addressPreview' => 'Vista previa de la dirección',
      'addressFormat' => 'Formato de la Dirección',
      'personNameFormat' => 'Formato de nombre de persona',
      'notificationSoundsDisabled' => 'Desactivar los sonidos de notificación',
      'newNotificationCountInTitle' => 'Mostrar nuevo número de notificación en el título de la página',
      'applicationName' => 'Nombre de la aplicación',
      'calendarEntityList' => 'Lista de entidades de calendario',
      'busyRangesEntityList' => 'Lista de entidades libres / ocupadas',
      'mentionEmailNotifications' => 'Se enviará un correo cuando sean mencionados en los mensajes',
      'massEmailDisableMandatoryOptOutLink' => 'Deshabilitar la obligatoridad del enlace "darse de baja"',
      'massEmailOpenTracking' => 'Seguimiento de apertura de correo electrónico',
      'massEmailVerp' => 'Utilice VERP',
      'activitiesEntityList' => 'Lista de entidades de actividades',
      'historyEntityList' => 'Lista de entidades de historia',
      'currencyFormat' => 'Formato de Moneda',
      'currencyDecimalPlaces' => 'Lugares decimales en la moneda',
      'aclAllowDeleteCreated' => 'Permitir eliminar registros creados',
      'adminNotifications' => 'Notificaciones del sistema en el panel de administración',
      'adminNotificationsNewVersion' => 'Mostrar notificación cuando la nueva versión de EspoCRM esté disponible',
      'adminNotificationsNewExtensionVersion' => 'Mostrar notificación cuando haya nuevas versiones de extensiones disponibles',
      'textFilterUseContainsForVarchar' => 'Utilice el operador \'contiene\' cuando filtre campos varchar',
      'phoneNumberNumericSearch' => 'Numeric phone number search',
      'phoneNumberInternational' => 'International phone numbers',
      'phoneNumberExtensions' => 'Phone number extensions',
      'phoneNumberPreferredCountryList' => 'Preferred telephone country codes',
      'authTokenPreventConcurrent' => 'Solo un token de autenticación por usuario',
      'scopeColorsDisabled' => 'Deshabilitar color de los ámbitos',
      'tabColorsDisabled' => 'Deshabilitar colores de pestañas',
      'tabIconsDisabled' => 'Deshabilitar íconos de pestañas',
      'emailAddressIsOptedOutByDefault' => 'Marcar nuevas direcciones de correo electrónico como excluídas',
      'outboundEmailBccAddress' => 'Dirección BCC para clientes externos',
      'cleanupDeletedRecords' => 'Limpiar registros eliminados',
      'addressCityList' => 'Lista de autocompletar de ciudades',
      'addressStateList' => 'Lista de autocompletar de estados',
      'fiscalYearShift' => 'Inicio del año fiscal',
      'jobRunInParallel' => 'Trabajos ejecutados en paralelo',
      'jobMaxPortion' => 'Máximo de trabajos ejecutándose',
      'jobPoolConcurrencyNumber' => 'Número de concurrencia del grupo de trabajos',
      'jobForceUtc' => 'Force UTC Time Zone',
      'daemonInterval' => 'Intervalo del demonio',
      'daemonMaxProcessNumber' => 'Máximo número de demonios ejecutándose',
      'daemonProcessTimeout' => 'Demonio Timeout',
      'cronDisabled' => 'Deshabilitar Tareas programadas',
      'maintenanceMode' => 'Modo de mantenimiento',
      'useWebSocket' => 'Usar WebSocket',
      'passwordRecoveryDisabled' => 'Deshabilitar recuperación de contraseña',
      'passwordRecoveryForAdminDisabled' => 'Deshabilitar la recuperación de contraseña para usuarios administradores',
      'passwordRecoveryForInternalUsersDisabled' => 'Deshabilitar la recuperación de contraseña para usuarios internos',
      'passwordRecoveryNoExposure' => 'Evite la exposición de la dirección de correo electrónico en el formulario de recuperación de contraseña',
      'passwordGenerateLength' => 'Longitud de las contraseñas generadas',
      'passwordStrengthLength' => 'Longitud mínima de contraseña',
      'passwordStrengthLetterCount' => 'Número de letras requeridas en la contraseña',
      'passwordStrengthNumberCount' => 'Número de dígitos requeridos en la contraseña',
      'passwordStrengthBothCases' => 'La contraseña debe contener letras mayúsculas y minúsculas',
      'auth2FA' => 'Habilitar autenticación de 2 factores',
      'auth2FAForced' => 'Obligar a los usuarios habituales a configurar 2FA',
      'auth2FAMethodList' => 'Métodos 2FA disponibles',
      'auth2FAInPortal' => 'Allow 2FA in portals',
      'workingTimeCalendar' => 'Working Time Calendar',
      'oidcClientId' => 'OIDC Client ID',
      'oidcClientSecret' => 'OIDC Client Secret',
      'oidcAuthorizationRedirectUri' => 'OIDC Authorization Redirect URI',
      'oidcAuthorizationEndpoint' => 'OIDC Authorization Endpoint',
      'oidcTokenEndpoint' => 'OIDC Token Endpoint',
      'oidcJwksEndpoint' => 'OIDC JSON Web Key Set Endpoint',
      'oidcJwtSignatureAlgorithmList' => 'OIDC JWT Allowed Signature Algorithms',
      'oidcScopes' => 'OIDC Scopes',
      'oidcGroupClaim' => 'OIDC Group Claim',
      'oidcCreateUser' => 'OIDC Create User',
      'oidcUsernameClaim' => 'OIDC Username Claim',
      'oidcTeams' => 'OIDC Teams',
      'oidcSync' => 'OIDC Sync',
      'oidcSyncTeams' => 'OIDC Sync Teams',
      'oidcFallback' => 'OIDC Fallback Login',
      'oidcAllowRegularUserFallback' => 'OIDC Allow fallback login for regular users',
      'oidcAllowAdminUser' => 'OIDC Allow OIDC login for admin users',
      'oidcLogoutUrl' => 'OIDC Logout URL',
      'oidcAuthorizationPrompt' => 'OIDC Authorization Prompt',
      'pdfEngine' => 'PDF Engine',
      'quickSearchFullTextAppendWildcard' => 'Append wildcard in quick search',
      'authIpAddressCheck' => 'Restrict access by IP address',
      'authIpAddressWhitelist' => 'IP Address Whitelist',
      'authIpAddressCheckExcludedUsers' => 'Users excluded from check',
      'addressCountryList' => 'Lista de autocompletar de países'
    ],
    'options' => [
      'authenticationMethod' => [
        'Oidc' => 'OIDC'
      ],
      'currencyFormat' => [
        1 => '10 USD',
        2 => '$10',
        3 => '10 $'
      ],
      'personNameFormat' => [
        'firstLast' => 'Primero último',
        'lastFirst' => 'Último primero',
        'firstMiddleLast' => 'Primero Segundo Nombre Apellido',
        'lastFirstMiddle' => 'Último primero medio'
      ],
      'streamEmailNotificationsTypeList' => [
        'Post' => 'Entradas',
        'Status' => 'Estados de actualizaciones',
        'EmailReceived' => 'Emails recibidos'
      ],
      'auth2FAMethodList' => [
        'Totp' => 'TOTP
',
        'Email' => 'Email',
        'Sms' => 'SMS'
      ]
    ],
    'tooltips' => [
      'authIpAddressCheckExcludedUsers' => 'Users that will be able to log in regardless whether their IP address is in the whitelist.',
      'authIpAddressWhitelist' => 'A list of IP addresses or ranges in CIDR notation.

Portals are not affected by restriction.',
      'workingTimeCalendar' => 'A working time calendar that will be applied to all users by default.',
      'displayListViewRecordCount' => 'Se mostrará un número total de registros en la vista de lista.',
      'currencyList' => 'Qué divisas estarán disponibles en el sistema.',
      'activitiesEntityList' => 'Qué registros estarán disponibles en el panel Actividades.',
      'historyEntityList' => 'Qué registros estarán disponibles en el panel Historial.',
      'calendarEntityList' => 'Qué registros estarán disponibles en el Calendario.',
      'addressStateList' => 'Indique sugerencias para los campos de dirección.',
      'addressCityList' => 'Sugerencias de ciudades para campos de direcciones.',
      'addressCountryList' => 'Sugerencias de países para campos de direcciones.',
      'exportDisabled' => 'Los usuarios no podrán exportar registros. Solo se permitirá el administrador.',
      'globalSearchEntityList' => 'Qué registros se pueden buscar con la búsqueda global.',
      'siteUrl' => 'Una URL de esta instancia de EspoCRM. Necesita cambiarlo si se muda a otro dominio.',
      'useCache' => 'No se recomienda deshabilitar, a menos que sea con fines de desarrollo.',
      'useWebSocket' => 'WebSocket permite la comunicación interactiva bidireccional entre un servidor y un navegador. Requiere configurar el demonio WebSocket en su servidor. Consulte la documentación para obtener más información.',
      'passwordRecoveryForInternalUsersDisabled' => 'Solo los usuarios del portal podrán recuperar la contraseña.',
      'passwordRecoveryNoExposure' => 'No será posible determinar si una dirección de correo electrónico específica está registrada en el sistema.',
      'emailAddressLookupEntityTypeList' => 'Para autocompletar la dirección de correo electrónico.',
      'emailAddressSelectEntityTypeList' => 'Entity types available when searching for an email address from a modal.',
      'emailNotificationsDelay' => 'Un mensaje se puede editar dentro del período de tiempo especificado antes de que se envíe la notificación.',
      'outboundEmailFromAddress' => 'La dirección de correo electrónico del sistema.',
      'smtpServer' => 'Si está vacío, se utilizará la cuenta de correo electrónico del grupo con la dirección de correo electrónico correspondiente.',
      'busyRangesEntityList' => 'Qué se tendrá en cuenta al mostrar rangos de tiempo ocupado en el programador y la línea de tiempo.',
      'massEmailVerp' => 'Ruta de retorno de sobre variable. Para un mejor manejo de los mensajes rebotados. Asegúrese de que su proveedor de SMTP lo admita.',
      'recordsPerPage' => 'Número de registros a mostrar inicialmente en las vistas.',
      'recordsPerPageSmall' => 'Número de registros a mostrar inicialmente en los paneles relacionados',
      'recordsPerPageSelect' => 'Number of records initially displayed when selecting records.',
      'recordsPerPageKanban' => 'Number of records initially displayed in kanban columns.',
      'outboundEmailIsShared' => 'Permitir a los usuarios enviar correos electrónicos desde esta dirección.',
      'followCreatedEntities' => 'Los usuarios seguirán automáticamente los registros que ellos crearon.',
      'emailMessageMaxSize' => 'Todos los correos entrantes que superen un tamaño especificado se omitirán.',
      'authTokenLifetime' => 'Define cuanto tiempo de vida tienen los tokens.
0 - significa que no caduca.',
      'authTokenMaxIdleTime' => 'Define cuándo caduca el Token luego del último acceso.
0 - significa que no caduca.',
      'userThemesDisabled' => 'Si está marcado, los usuarios no podrán seleccionar otro tema.',
      'ldapUsername' => 'El sistema de usuario DN completo que permite a los usuarios buscar otros. E.g. "CN=LDAP usuario del sistema,OU=users,OU=espocrm, DC=test,DC=lan".',
      'ldapPassword' => 'La contraseña para acceder al servidor LDAP.',
      'ldapAuth' => 'Credenciales de acceso para el servidor LDAP.',
      'ldapUserNameAttribute' => 'El atributo para identificar al usuario.
Por ejemplo: "userPrincipalName" o "sAMAccountName" para Active Directory, "uid" para OpenLDAP.',
      'ldapUserObjectClass' => 'Atributo ObjectClass para buscar usuarios. Por ejemplo: "person" para AD, "inetOrgPerson" para OpenLDAP.',
      'ldapAccountCanonicalForm' => 'El tipo de forma canónica de su cuenta. Hay 4 opciones:

- \'Dn\' - el formulario en el formato CN=tester,OU=espocrm,DC=test, DC=lan\'.

- \'Username\': el formulario \'tester\'.

- \'Backslash\': el formulario \'COMPANY\\tester\'.

- \'Principal\': el formulario \'tester@company.com\'.',
      'ldapBindRequiresDn' => 'La opción para formatear el nombre de usuario en el formulario de DN.',
      'ldapBaseDn' => 'La base DN predeterminado utilizado para la búsqueda de los usuarios. E.g. "OU=users,OU=espocrm,DC=test, DC=lan".',
      'ldapTryUsernameSplit' => 'La opción de dividir un nombre de usuario con el dominio.',
      'ldapOptReferrals' => 'La opción de dividir un nombre de usuario con el dominio.',
      'ldapPortalUserLdapAuth' => 'Permita que los usuarios del portal utilicen la autenticación LDAP en lugar de la autenticación Espo.',
      'ldapCreateEspoUser' => 'Esta opción permite EspoCRM para crear un usuario del LDAP.',
      'ldapUserFirstNameAttribute' => 'atributo LDAP que se utiliza para determinar el nombre de usuario primero. E.g. "givenname".',
      'ldapUserLastNameAttribute' => 'LDAP attribute which is used to determine the user last name. E.g. "sn".',
      'ldapUserTitleAttribute' => 'LDAP attribute which is used to determine the user title. E.g. "title".',
      'ldapUserEmailAddressAttribute' => 'LDAP attribute which is used to determine the user email address. E.g. "mail".',
      'ldapUserPhoneNumberAttribute' => 'LDAP attribute which is used to determine the user phone number. E.g. "telephoneNumber".',
      'ldapUserLoginFilter' => 'The filter which allows to restrict users who able to use EspoCRM. E.g. "memberOf=CN=espoGroup, OU=groups,OU=espocrm, DC=test,DC=lan".',
      'ldapAccountDomainName' => 'The domain which is used for authorization to LDAP server.',
      'ldapAccountDomainNameShort' => 'The short domain which is used for authorization to LDAP server.',
      'ldapUserTeams' => 'Equipos de usuario creado. Para más información, véase el perfil de usuario.',
      'ldapUserDefaultTeam' => 'equipo predeterminado de usuario creado. Para más información, véase el perfil de usuario.',
      'ldapPortalUserPortals' => 'Portales predeterminados para el usuario del portal creados',
      'ldapPortalUserRoles' => 'Roles predeterminados para el usuario del portal creados',
      'b2cMode' => 'Por defecto EspoCRM esta adaptado para B2B. Usted puede cambiarlo a B2C.',
      'currencyDecimalPlaces' => 'Número de decimales. Si está vacía, se mostrarán todas las posiciones decimales disponibles.',
      'aclStrictMode' => 'Activado: el acceso a los ámbitos estará prohibido si no está especificado en roles.

Deshabilitado: se permitirá el acceso a ámbitos si no está especificado en roles.',
      'aclAllowDeleteCreated' => 'Los usuarios podrán eliminar sus propios registros, incluso si no tienen un acceso de eliminación.',
      'textFilterUseContainsForVarchar' => 'Si no está marcado, se utiliza el operador \'comienza con\'. Puede usar el comodín \'%\'.',
      'streamEmailNotificationsEntityList' => 'Notificaciones por correo electrónico sobre actualizaciones de flujo de registros seguidos. Los usuarios recibirán notificaciones por correo electrónico solo para los tipos de entidad especificados.',
      'authTokenPreventConcurrent' => 'Los usuarios no podrán iniciar sesión en varios dispositivos simultáneamente.',
      'emailAddressIsOptedOutByDefault' => 'Al crear un nuevo registro, la dirección de correo electrónico se marcará como excluida.',
      'cleanupDeletedRecords' => 'Los registros eliminados se eliminarán de la base de datos después de un tiempo.',
      'jobRunInParallel' => 'Los trabajos se ejecutarán en procesos paralelos.',
      'jobPoolConcurrencyNumber' => 'Número máximo de procesos ejecutados simultáneamente.',
      'jobMaxPortion' => 'Número máximo de trabajos procesados por una ejecución.',
      'jobForceUtc' => 'Use the UTC time zone for scheduled jobs. Otherwise, the time zone set in settings will be used.',
      'daemonInterval' => 'Intervalo entra la ejecución de cada Tarea Programada. En segundos.',
      'daemonMaxProcessNumber' => 'Número máximo de Tareas programada ejecutados simultáneamente.',
      'daemonProcessTimeout' => 'Tiempo máximo de ejecución (en segundos) asignado para un solo proceso cron.',
      'cronDisabled' => 'Las tareas Programadas no se ejecutarán',
      'maintenanceMode' => 'Solo los administradores tendrán acceso al sistema.',
      'oidcGroupClaim' => 'A claim to use for team mapping.',
      'oidcFallback' => 'Allow login by username/password.',
      'oidcCreateUser' => 'Create a new user in Espo when no matching user found.',
      'oidcSync' => 'Sync user data (on every login).',
      'oidcSyncTeams' => 'Sync user teams (on every login).',
      'oidcUsernameClaim' => 'A claim to use for a username (for user matching and creation).',
      'oidcTeams' => 'Espo teams mapped against groups/teams/roles of the identity provider. Teams with an empty mapping value will be always assigned to a user (when creating or syncing).',
      'oidcLogoutUrl' => 'An URL the browser will redirect to after logging out from Espo. Intended for clearing the session information in the browser and doing logging out on the provider side. Usually the URL contains a redirect-URL parameter, to return back to Espo.

Available placeholders:
* `{siteUrl}`
* `{clientId}`',
      'quickSearchFullTextAppendWildcard' => 'Append a wildcard to an autocomplete search query when Full-Text search is enabled. Reduces search performance.'
    ],
    'labels' => [
      'Group Tab' => 'Ficha Grupo',
      'Divider' => 'Divider',
      'System' => 'Sistema',
      'Locale' => 'Localización',
      'Search' => 'Buscar',
      'Misc' => 'Misceláneos',
      'SMTP' => 'SMTP',
      'General' => 'General',
      'Phone Numbers' => 'Phone Numbers',
      'Navbar' => 'Navbar',
      'Dashboard' => 'Dashboard',
      'Configuration' => 'Configuración',
      'In-app Notifications' => 'Notificaciones del sistema',
      'Email Notifications' => 'Notificaciones de correo',
      'Currency Settings' => 'Ajustes de moneda',
      'Currency Rates' => 'Tasas de conversión de divisas',
      'Mass Email' => 'Correo masivo',
      'Test Connection' => 'Probar conexión',
      'Connecting' => 'Conectando...',
      'Activities' => 'Actividades planeadas',
      'Admin Notifications' => 'Notificaciones de administrador',
      'Passwords' => 'Contraseñas',
      '2-Factor Authentication' => 'Autenticación de 2 factores',
      'Attachments' => 'Attachments',
      'IdP Group' => 'IdP Group',
      'Access' => 'Access',
      'Strength' => 'Strength',
      'Recovery' => 'Recovery'
    ],
    'messages' => [
      'ldapTestConnection' => 'La conexión fue establecida con éxito.'
    ]
  ],
  'Stream' => [
    'messages' => [
      'infoMention' => 'Escriba **@nombredeusuario** para mencionar al usuario en la publicación.',
      'infoSyntax' => 'Sintaxis de markdown disponible',
      'couldNotAddFollowerUserHasNoAccessToStream' => 'Could not add the user \'{userName}\' to the followers. The user does not have \'stream\' access to the record.'
    ],
    'syntaxItems' => [
      'code' => 'código',
      'multilineCode' => 'código multilínea',
      'strongText' => 'texto en negrita',
      'emphasizedText' => 'texto enfatizado',
      'deletedText' => 'texto eliminado',
      'blockquote' => 'bloque de cita',
      'link' => 'enlace'
    ]
  ],
  'Team' => [
    'fields' => [
      'name' => 'Nombre',
      'roles' => 'Roles',
      'layoutSet' => 'Conjunto de diseño',
      'workingTimeCalendar' => 'Working Time Calendar',
      'positionList' => 'Lista de puestos',
      'userRole' => 'User Role'
    ],
    'links' => [
      'users' => 'Usuarios',
      'notes' => 'Notas',
      'roles' => 'Roles',
      'layoutSet' => 'Conjunto de diseño',
      'workingTimeCalendar' => 'Working Time Calendar',
      'inboundEmails' => 'Cuentas de correo grupales',
      'groupEmailFolders' => 'Group Email Folders'
    ],
    'tooltips' => [
      'workingTimeCalendar' => 'A calendar will be applied to users who have this team set as a Default Team.',
      'layoutSet' => 'Proporciona la capacidad de tener diseños que difieran de los estándar. El Conjunto de diseño se aplicará a los usuarios que tengan este equipo configurado como Equipo predeterminado.',
      'roles' => 'Todos los usuarios de este equipo tendrán acceso a la configuración desde los roles seleccionados',
      'positionList' => 'Puestos disponibles en este equipo. Por ejemplo Vendedor, Gerente.'
    ],
    'labels' => [
      'Create Team' => 'Crear equipo'
    ]
  ],
  'Template' => [
    'fields' => [
      'name' => 'Nombre',
      'body' => 'Cuerpo',
      'entityType' => 'Tipo de entidad',
      'header' => 'Cabecera',
      'footer' => 'Pié',
      'leftMargin' => 'Margen Izquierdo',
      'topMargin' => 'Margen Superior',
      'rightMargin' => 'Margen Derecho',
      'bottomMargin' => 'Margen Inferior',
      'printFooter' => 'Imprimir Pié',
      'printHeader' => 'Print Header',
      'footerPosition' => 'Posición del Pié',
      'headerPosition' => 'Posición del encabezado',
      'variables' => 'Etiquetas disponibles.',
      'pageOrientation' => 'Oriteción de página',
      'pageFormat' => 'Formato de papel',
      'pageWidth' => 'Ancho de página (mm)',
      'pageHeight' => 'Altura de página (mm)',
      'fontFace' => 'Fuente',
      'title' => 'Title',
      'style' => 'Style'
    ],
    'links' => [],
    'labels' => [
      'Create Template' => 'Crear plantilla'
    ],
    'options' => [
      'pageOrientation' => [
        'Portrait' => 'Vertical',
        'Landscape' => 'Horizontal'
      ],
      'pageFormat' => [
        'Custom' => 'Personalizada'
      ],
      'placeholders' => [
        'pagebreak' => 'Salto de página',
        'today' => 'Hoy (fecha)',
        'now' => 'Ahora (fecha/hora)'
      ],
      'fontFace' => [
        'kozgopromedium' => '
Kozgo Pro Medium',
        'kozminproregular' => '
Kozmin Pro Regular',
        'msungstdlight' => '
Msung Std Light',
        'stsongstdlight' => '
STSong Std Light',
        'symbol' => 'Símbolo'
      ]
    ],
    'tooltips' => [
      'footer' => 'Use {pageNumber} para imprimir el número de página.',
      'variables' => 'Copie y Pegue la etiqueta necesaria en el encabezado, cuerpo o pie de página.'
    ]
  ],
  'User' => [
    'fields' => [
      'name' => 'Nombre',
      'userName' => 'Nombre de Usuario',
      'title' => 'Título',
      'type' => 'Tipo',
      'isAdmin' => 'Es administrador',
      'defaultTeam' => 'Equipo por defecto',
      'emailAddress' => 'Correo electrónico',
      'phoneNumber' => 'Teléfono',
      'roles' => 'Roles',
      'portals' => 'Portales',
      'portalRoles' => 'Roles del portal',
      'teamRole' => 'Puesto',
      'password' => 'Contraseña',
      'currentPassword' => 'Contraseña Actual',
      'passwordConfirm' => 'Confirmar Contraseña',
      'newPassword' => 'Nueva Contraseña',
      'newPasswordConfirm' => 'Confirmar Contraseña Nueva',
      'yourPassword' => 'Tu contraseña actual',
      'avatar' => 'Avatar',
      'avatarColor' => 'Avatar Color',
      'isActive' => 'Está activo',
      'isPortalUser' => 'Es usuario del portal',
      'contact' => 'Contacto',
      'accounts' => 'Cuentas',
      'account' => 'Cuenta (principal)',
      'sendAccessInfo' => 'Enviar información de acceso al usuario',
      'portal' => 'Portal',
      'gender' => 'Sexo',
      'position' => 'Puesto en el equipo',
      'ipAddress' => 'Dirección IP',
      'passwordPreview' => 'Vista previa de la contraseña',
      'isSuperAdmin' => 'Es superadministrador',
      'lastAccess' => 'Último acceso',
      'apiKey' => 'Clave de API',
      'secretKey' => 'Clave de secreto',
      'dashboardTemplate' => 'Plantilla de escritorio',
      'workingTimeCalendar' => 'Working Time Calendar',
      'auth2FA' => '2FA',
      'authMethod' => 'Método de autenticación',
      'auth2FAEnable' => 'Habilitar autenticación de 2 factores',
      'auth2FAMethod' => 'Método 2FA',
      'auth2FATotpSecret' => '2FA TOTP Secreto',
      'layoutSet' => 'Layout Set',
      'acceptanceStatus' => 'Estado de Aceptación',
      'acceptanceStatusMeetings' => 'Estado de aceptación (Reuniones)',
      'acceptanceStatusCalls' => 'Estado de aceptación (Llamadas)'
    ],
    'links' => [
      'defaultTeam' => 'Equipo predeterminado',
      'teams' => 'Equipos',
      'roles' => 'Roles',
      'notes' => 'Notas',
      'portals' => 'Portales',
      'portalRoles' => 'Roles del portal',
      'contact' => 'Contacto',
      'accounts' => 'Cuentas',
      'account' => 'Cuenta (principal)',
      'tasks' => 'Tareas',
      'userData' => 'Datos del usuario',
      'dashboardTemplate' => 'Plantilla de escritorio',
      'workingTimeCalendar' => 'Working Time Calendar',
      'workingTimeRanges' => 'Working Time Exceptions',
      'layoutSet' => 'Layout Set',
      'targetLists' => 'Lista de objetivos'
    ],
    'labels' => [
      'Create User' => 'Crear usuario',
      'Generate' => 'Generar',
      'Access' => 'Acceso',
      'Preferences' => 'Preferencias',
      'Change Password' => 'Cambiar Contraseña',
      'Teams and Access Control' => 'Equipos y control de acceso',
      'Forgot Password?' => '¿Olvidó la Contraseña?',
      'Password Change Request' => 'Solicitar Cambio de Contraseña',
      'Email Address' => 'Correo electrónico',
      'External Accounts' => 'Cuentas externas',
      'Email Accounts' => 'Cuentas de correo',
      'Portal' => 'Portal',
      'Create Portal User' => 'Crear usuario del portal',
      'Proceed w/o Contact' => 'Continuar sin contacto',
      'Generate New API Key' => 'Generar una nueva clave de API',
      'Generate New Password' => 'Generar nueva contraseña',
      'Send Password Change Link' => 'Send Password Change Link',
      'Back to login form' => 'Volver al formulario de inicio de sesión',
      'Requirements' => 'Requisitos',
      'Security' => 'Seguridad',
      'Reset 2FA' => 'Reiniciar 2FA',
      'Code' => 'Código',
      'Secret' => 'Secreto',
      'Send Code' => 'Send Code',
      'Login Link' => 'Login Link'
    ],
    'tooltips' => [
      'defaultTeam' => 'Todos los registros creados por este usuario serán relacionados a este equipo por defecto.',
      'userName' => 'Letras a-z, números 0-9 y guiones bajos están permitidos',
      'isAdmin' => 'El usuario administrador puede tener acceso a todo.',
      'isActive' => 'Si lo desmarca, el usuario no podrá iniciar sesión.',
      'teams' => 'Equipos a los que este usuario pertenece. Nivel de control de acceso se hereda de los roles de equipo.',
      'roles' => 'Roles de acceso adicionales. Úsalo si el usuario no pertenece a ningún equipo o si necesita ampliar el nivel de control de acceso solo para este usuario.',
      'portalRoles' => 'Roles adicionales del portal. Utilícelos para extender el nivel de acceso exclusivamente para este usuario.',
      'portals' => 'El usuario tiene accesos a los siguientes portales.',
      'layoutSet' => 'Layouts from a specified set will be applied for the user instead of default ones.'
    ],
    'messages' => [
      '2faMethodNotConfigured' => 'The 2FA method is not fully configured in the system.',
      'loginAs' => 'Open the login link in an incognito window to preserve your current session. Use your admin credentials to log in.',
      'sendPasswordChangeLinkConfirmation' => 'An email with a unique link will be sent to the user allowing them to change their password. The link will expire after a specific amount of time.',
      'passwordRecoverySentIfMatched' => 'Suponiendo que los datos ingresados coincidieran con cualquier cuenta de usuario.',
      'passwordStrengthLength' => 'Debe tener al menos {length} caracteres de longitud.',
      'passwordStrengthLetterCount' => 'Debe contener al menos {count} letras.',
      'passwordStrengthNumberCount' => 'Debe contener al menos {count} dígito(s).',
      'passwordStrengthBothCases' => 'Debe contener letras en mayúscula y minúscula.',
      'passwordWillBeSent' => 'La Contraseña será enviada al correo electrónico del usuario',
      'passwordChanged' => 'La Contraseña ha sido cambiada',
      'userCantBeEmpty' => 'El nombre de usuario no puede estar vacío',
      'wrongUsernamePassword' => 'Nombre de usuario/contraseña incorrectos',
      'failedToLogIn' => 'Failed to log in',
      'emailAddressCantBeEmpty' => 'La dirección de correo no puede estar vacía',
      'userNameEmailAddressNotFound' => 'Nombre de Usuario/Correo no encontrado',
      'forbidden' => 'Prohibido, por favor intente después',
      'uniqueLinkHasBeenSent' => 'El enlace único ha sido enviado a la dirección de correo electrónico especificada.',
      'passwordChangedByRequest' => 'La contraseña ha sido cambiada.',
      'setupSmtpBefore' => 'Debe configurar [Configuración SMTP]({url}) para que el sistema pueda enviar la contraseña por correo electrónico.',
      'userNameExists' => 'Nombre de usuario ya existe',
      'loginError' => 'Error occurred',
      'wrongCode' => 'Código incorrecto',
      'codeIsRequired' => 'El código es obligatorio',
      'yourAuthenticationCode' => 'Your authentication code: {code}.',
      'choose2FaSmsPhoneNumber' => 'Select a phone number that will be used for 2FA.',
      'choose2FaEmailAddress' => 'Select an email address that will be used for 2FA. It\'s highly recommended to use a non-primary email address.',
      'enterCodeSentInEmail' => 'Enter the code sent to your email address.',
      'enterCodeSentBySms' => 'Enter the code sent by SMS to your phone number.',
      'enterTotpCode' => 'Ingrese un código de su aplicación de autenticación.',
      'verifyTotpCode' => 'Escanee el código QR con su aplicación de autenticación móvil. Si tiene problemas para escanear, puede ingresar el secreto manualmente. Después de eso, verá un código de 6 dígitos en su aplicación. Ingresar este código en el campo de abajo.',
      'generateAndSendNewPassword' => 'Se generará una nueva contraseña y se enviará a la dirección de correo electrónico del usuario.',
      'security2FaResetConfirmation' => '¿Está seguro de que desea restablecer la configuración actual de 2FA?',
      'auth2FARequiredHeader' => 'Se requiere autenticación de 2 factores',
      'auth2FARequired' => 'Debe configurar la autenticación de 2 factores. Utilice una aplicación de autenticación en su teléfono móvil (por ejemplo, Google Authenticator).',
      'ldapUserInEspoNotFound' => 'El usuario no se encuentra en EspoCRM. Póngase en contacto con su administrador para crear el usuario.',
      'passwordChangeRequestNotFound' => 'The password change request is not found. It might be expired. Try to initiate a new password recovery from the [login page]({url}).',
      'defaultTeamIsNotUsers' => 'Default Team should be one of user\'s Teams'
    ],
    'options' => [
      'gender' => [
        '' => 'No definido',
        'Male' => 'Masculino',
        'Female' => 'Femenino',
        'Neutral' => 'Neutral'
      ],
      'type' => [
        'regular' => 'Regular',
        'admin' => 'Administrador',
        'portal' => 'Portal',
        'system' => 'SIstema',
        'super-admin' => 'Superadministrador',
        'api' => 'API'
      ],
      'authMethod' => [
        'ApiKey' => 'Clave de API',
        'Hmac' => 'HMAC'
      ]
    ],
    'boolFilters' => [
      'onlyMyTeam' => 'Solo de mi equipo',
      'onlyMe' => 'OnlyMe'
    ],
    'presetFilters' => [
      'active' => 'Activo',
      'activePortal' => 'Portales activos',
      'activeApi' => 'API Activa'
    ],
    'actions' => [
      'changePosition' => 'Change Position'
    ]
  ],
  'Webhook' => [
    'labels' => [
      'Create Webhook' => 'Crear Webhook'
    ],
    'fields' => [
      'event' => 'Evento',
      'url' => 'URL',
      'isActive' => 'Está activo',
      'user' => 'Usuario de API',
      'entityType' => 'Tipo de entidad',
      'field' => 'Campo',
      'secretKey' => 'Clave de secreto'
    ],
    'links' => [
      'user' => 'Usuario'
    ]
  ],
  'WebhookQueueItem' => [
    'fields' => [
      'event' => 'Event',
      'webhook' => 'Webhook',
      'target' => 'Target',
      'data' => 'Data',
      'status' => 'Status',
      'processedAt' => 'Processed At',
      'attempts' => 'Attempts',
      'processAt' => 'Process At'
    ],
    'links' => [
      'webhook' => 'Webhook'
    ],
    'options' => [
      'status' => [
        'Pending' => 'Pending',
        'Success' => 'Success',
        'Failed' => 'Failed'
      ]
    ]
  ],
  'WorkingTimeCalendar' => [
    'labels' => [
      'Create WorkingTimeCalendar' => 'Create Calendar'
    ],
    'fields' => [
      'timeZone' => 'Time Zone',
      'timeRanges' => 'Workday Schedule',
      'weekday0' => 'Sun',
      'weekday1' => 'Mon',
      'weekday2' => 'Tue',
      'weekday3' => 'Wed',
      'weekday4' => 'Thu',
      'weekday5' => 'Fri',
      'weekday6' => 'Sat',
      'weekday0TimeRanges' => 'Sun Schedule',
      'weekday1TimeRanges' => 'Mon Schedule',
      'weekday2TimeRanges' => 'Tue Schedule',
      'weekday3TimeRanges' => 'Wed Schedule',
      'weekday4TimeRanges' => 'Thu Schedule',
      'weekday5TimeRanges' => 'Fri Schedule',
      'weekday6TimeRanges' => 'Sat Schedule'
    ],
    'links' => [
      'ranges' => 'Exceptions'
    ]
  ],
  'WorkingTimeRange' => [
    'labels' => [
      'Create WorkingTimeRange' => 'Create Exception',
      'Calendars' => 'Calendars'
    ],
    'fields' => [
      'timeRanges' => 'Schedule',
      'dateStart' => 'Date Start',
      'dateEnd' => 'Date End',
      'type' => 'Type',
      'calendars' => 'Calendars',
      'users' => 'Users'
    ],
    'links' => [
      'calendars' => 'Calendars',
      'users' => 'Users'
    ],
    'options' => [
      'type' => [
        'Non-working' => 'Non-working',
        'Working' => 'Working'
      ]
    ],
    'presetFilters' => [
      'actual' => 'Actual'
    ],
    'tooltips' => [
      'calendars' => 'Calendars to apply the exception to. The exception will be applied to all users of selected calendars.

Leave the field empty if you need to apply the exception only for specific users.',
      'users' => 'Specific users to apply the exception to.'
    ]
  ],
  'Account' => [
    'fields' => [
      'name' => 'Nombre',
      'emailAddress' => 'Correo electrónico',
      'website' => 'Sitio web',
      'phoneNumber' => 'Teléfono',
      'billingAddress' => 'Dirección de facturación',
      'shippingAddress' => 'Dirección de envío',
      'description' => 'Descripción',
      'sicCode' => 'Código SIC',
      'industry' => 'Industria',
      'type' => 'Tipo',
      'contactRole' => 'Título',
      'contactIsInactive' => 'Inactivo',
      'campaign' => 'Campaña',
      'targetLists' => 'Lista de objetivos',
      'targetList' => 'Lista de objetivos',
      'originalLead' => 'Posible cliente de origen'
    ],
    'links' => [
      'contacts' => 'Contactos',
      'contactsPrimary' => 'Contacts (primary)',
      'opportunities' => 'Oportunidades',
      'cases' => 'Tickets',
      'documents' => 'Documentos',
      'meetingsPrimary' => 'Reuniones (ampliado)',
      'callsPrimary' => 'Llamadas (ampliado)',
      'tasksPrimary' => 'Tareas (ampliado)',
      'emailsPrimary' => 'Correos (ampliado)',
      'targetLists' => 'Lista de objetivos',
      'campaignLogRecords' => 'Registro de Campaña',
      'campaign' => 'Campaña',
      'portalUsers' => 'Usuarios del portal',
      'originalLead' => 'Posible cliente de origen'
    ],
    'options' => [
      'type' => [
        'Customer' => 'Cliente',
        'Investor' => 'Inversor',
        'Partner' => 'Socio',
        'Reseller' => 'Revendedor'
      ],
      'industry' => [
        'Aerospace' => 'Aeroespacial',
        'Agriculture' => 'Agrícola',
        'Advertising' => 'Publicidad',
        'Apparel & Accessories' => 'Ropa y accesorios',
        'Architecture' => 'Arquitectura',
        'Automotive' => 'Automotriz',
        'Banking' => 'Banca',
        'Biotechnology' => 'Biotecnología',
        'Building Materials & Equipment' => 'Materiales de construcción y equipamiento',
        'Chemical' => 'Química',
        'Construction' => 'Construcción',
        'Computer' => 'Computación',
        'Defense' => 'Defensa',
        'Creative' => 'Creativa',
        'Culture' => 'Cultural',
        'Consulting' => 'Consultoría',
        'Education' => 'Educación',
        'Electronics' => 'Electrónicos',
        'Electric Power' => 'Energía eléctrica',
        'Energy' => 'Energía',
        'Entertainment & Leisure' => 'Entretenimiento y ocio',
        'Finance' => 'Finanzas',
        'Food & Beverage' => 'Alimentación y bebidas',
        'Grocery' => 'Comestibles',
        'Hospitality' => 'Hostelería',
        'Healthcare' => 'Cuidado de la salud',
        'Insurance' => 'Seguros',
        'Legal' => 'Jurídica',
        'Manufacturing' => 'Fabricación',
        'Mass Media' => 'Medios masivos',
        'Mining' => 'Minería',
        'Music' => 'Música',
        'Marketing' => 'Marketing',
        'Publishing' => 'Publicaciones',
        'Petroleum' => 'Petróleo',
        'Real Estate' => 'Bienes raices',
        'Retail' => 'Venta al por menor',
        'Shipping' => 'Naviera',
        'Service' => 'Servicio',
        'Support' => 'Soporte',
        'Sports' => 'Deportes',
        'Software' => 'Software',
        'Technology' => 'Tecnología',
        'Telecommunications' => 'Telecomunicaciones',
        'Television' => 'Televisión',
        'Testing, Inspection & Certification' => 'Pruebas, inspección y certificación',
        'Transportation' => 'Transporte',
        'Travel' => 'Viajes',
        'Venture Capital' => 'Capital de riesgo',
        'Wholesale' => 'Venta al por mayor',
        'Water' => 'Agua'
      ]
    ],
    'labels' => [
      'Create Account' => 'Crear cuenta',
      'Copy Billing' => 'Copiar desde facturación',
      'Set Primary' => 'Establecer como principal'
    ],
    'presetFilters' => [
      'customers' => 'Clientes',
      'partners' => 'Socios',
      'recentlyCreated' => 'Creado recientemente'
    ]
  ],
  'Calendar' => [
    'modes' => [
      'month' => 'Mes',
      'week' => 'Semana',
      'day' => 'Día',
      'agendaWeek' => 'Semana',
      'agendaDay' => 'Día',
      'timeline' => 'Línea de tiempo'
    ],
    'labels' => [
      'Today' => 'Hoy',
      'Create' => 'Crear',
      'Shared' => 'Compartido',
      'Add User' => 'Agregar usuario',
      'current' => 'actual',
      'time' => 'hora',
      'User List' => 'Lista de usuarios',
      'Manage Users' => 'Administrar usuarios',
      'View Calendar' => 'Ver calendario',
      'Create Shared View' => 'Crear vista compartida'
    ]
  ],
  'Call' => [
    'fields' => [
      'name' => 'Nombre',
      'parent' => 'Padre',
      'status' => 'Estado',
      'dateStart' => 'Fecha de comienzo',
      'dateEnd' => 'Fecha de finalización',
      'direction' => 'Dirección',
      'duration' => 'Duración',
      'description' => 'Descripción',
      'users' => 'Usuarios',
      'contacts' => 'Contactos',
      'leads' => 'Posibles clientes',
      'reminders' => 'Recordatorios',
      'account' => 'Cuenta',
      'acceptanceStatus' => 'Estado de aceptación'
    ],
    'links' => [],
    'options' => [
      'status' => [
        'Planned' => 'Planeadas',
        'Held' => 'Celebradas',
        'Not Held' => 'Sin celebrar'
      ],
      'direction' => [
        'Outbound' => 'Saliente',
        'Inbound' => 'Entrante'
      ],
      'acceptanceStatus' => [
        'None' => 'Ninguno',
        'Accepted' => 'Aceptado',
        'Declined' => 'Rechazado',
        'Tentative' => 'Tentativa'
      ]
    ],
    'massActions' => [
      'setHeld' => 'Marcar como celebrada',
      'setNotHeld' => 'Marcar como No celebrada'
    ],
    'labels' => [
      'Create Call' => 'Crear llamada',
      'Set Held' => 'Marcar como celebrada',
      'Set Not Held' => 'Marcar como No celebrada',
      'Send Invitations' => 'Enviar Invitaciones'
    ],
    'presetFilters' => [
      'planned' => 'Planeadas',
      'held' => 'Celebradas',
      'todays' => 'De hoy'
    ]
  ],
  'Campaign' => [
    'fields' => [
      'name' => 'Nombre',
      'description' => 'Descripción',
      'status' => 'Estado',
      'type' => 'Tipo',
      'startDate' => 'Fecha de inicio',
      'endDate' => 'Fecha de finalización',
      'targetLists' => 'Lista de objetivos',
      'excludingTargetLists' => 'Lista de objetivos excluídos',
      'sentCount' => 'Enviado',
      'openedCount' => 'Abierto',
      'clickedCount' => 'Cliqueados',
      'optedOutCount' => 'Se dieron de baja',
      'bouncedCount' => 'Rebotados',
      'optedInCount' => 'Se dieron de alta',
      'hardBouncedCount' => 'Rebotados Duro',
      'softBouncedCount' => 'Rebotado Suave',
      'leadCreatedCount' => 'Posibles clientes creados',
      'revenue' => 'Ingresos',
      'revenueConverted' => 'ingresos (convertido)',
      'budget' => 'Presupuesto',
      'budgetConverted' => 'Presupuesto (convertido)',
      'budgetCurrency' => 'Moneda de presupuesto',
      'contactsTemplate' => 'Plantilla de contactos',
      'leadsTemplate' => 'Plantilla de posible cliente',
      'accountsTemplate' => 'Plantilla de cuentas',
      'usersTemplate' => 'Plantillas de usuarios',
      'mailMergeOnlyWithAddress' => 'Saltar registros sin dirección completa'
    ],
    'links' => [
      'targetLists' => 'Lista de objetivos',
      'excludingTargetLists' => 'Lista de objetivos excluídos',
      'accounts' => 'Cuentas',
      'contacts' => 'Contactos',
      'leads' => 'Posibles clientes',
      'opportunities' => 'Oportunidades',
      'campaignLogRecords' => 'Registros',
      'massEmails' => 'Correos masivos',
      'trackingUrls' => 'URLs de seguimiento',
      'contactsTemplate' => 'Plantilla de contactos',
      'leadsTemplate' => 'Plantilla de posible cliente',
      'accountsTemplate' => 'Plantilla de cuentas',
      'usersTemplate' => 'Plantillas de usuarios'
    ],
    'options' => [
      'type' => [
        'Email' => 'Correo electrónico',
        'Web' => 'Web',
        'Television' => 'Televisión',
        'Radio' => 'Radio',
        'Newsletter' => 'Boletín de noticias',
        'Mail' => 'Correo'
      ],
      'status' => [
        'Planning' => 'Planificación',
        'Active' => 'Activo',
        'Inactive' => 'Inactivo',
        'Complete' => 'Completada'
      ]
    ],
    'labels' => [
      'Create Campaign' => 'Crear campaña',
      'Target Lists' => 'Lista de objetivos',
      'Statistics' => 'Estadísticas',
      'hard' => 'duro',
      'soft' => 'suave',
      'Unsubscribe' => 'Desuscribirse',
      'Mass Emails' => 'Correos masivos',
      'Email Templates' => 'Plantillas de correos',
      'Unsubscribe again' => 'Cancelar otra vez la suscripción',
      'Subscribe again' => 'Suscribirse nuevamente',
      'Create Target List' => 'Crear lista de obejtivos',
      'Mail Merge' => 'Combinar correspondencia',
      'Generate Mail Merge PDF' => 'Generar PDF de combinación de correspondencia'
    ],
    'presetFilters' => [
      'active' => 'Activo'
    ],
    'messages' => [
      'unsubscribed' => 'Usted ha cancelado la suscripción a nuestra lista de correo.',
      'subscribedAgain' => 'Se ha vuelto a suscribir.'
    ],
    'tooltips' => [
      'targetLists' => 'Los objetivos que deben recibir los mensajes.',
      'excludingTargetLists' => 'Los objetivos que no deben recibir mensajes.'
    ]
  ],
  'CampaignLogRecord' => [
    'fields' => [
      'action' => 'Acción',
      'actionDate' => 'Fecha',
      'data' => 'Datos',
      'campaign' => 'Campaña',
      'parent' => 'Objetivo',
      'object' => 'Objeto',
      'application' => 'Aplicacion',
      'queueItem' => 'Elemento de la cola',
      'stringData' => 'Cadena de datos',
      'stringAdditionalData' => 'Cadena de datos adicional',
      'isTest' => 'Es una prueba'
    ],
    'links' => [
      'queueItem' => 'Elemento de la cola',
      'parent' => 'Padre',
      'object' => 'Objeto',
      'campaign' => 'Campaña'
    ],
    'options' => [
      'action' => [
        'Sent' => 'Enviado',
        'Opened' => 'Abierto',
        'Opted Out' => 'Se dieron de baja',
        'Bounced' => 'Rebotados',
        'Clicked' => 'Cliqueados',
        'Lead Created' => 'Posible cliente creado',
        'Opted In' => 'Se dieron de alta'
      ]
    ],
    'labels' => [
      'All' => 'Todos'
    ],
    'presetFilters' => [
      'sent' => 'Enviado',
      'opened' => 'Abierto',
      'optedOut' => 'Se dieron de baja',
      'optedIn' => 'Se dieron de alta',
      'bounced' => 'Rebotados',
      'clicked' => 'Cliqueados',
      'leadCreated' => 'Posible cliente creado'
    ]
  ],
  'CampaignTrackingUrl' => [
    'fields' => [
      'url' => 'URL',
      'action' => 'Acción',
      'urlToUse' => 'Código para insertar en lugar de la URL',
      'message' => 'Mensaje',
      'campaign' => 'Campaña'
    ],
    'links' => [
      'campaign' => 'Campaña'
    ],
    'labels' => [
      'Create CampaignTrackingUrl' => 'Crear URL de seguimiento'
    ],
    'options' => [
      'action' => [
        'Redirect' => 'Redirigir',
        'Show Message' => 'Mostrar mensaje'
      ]
    ],
    'tooltips' => [
      'url' => 'El destinatario será redirigido a esta ubicación después de seguir el enlace.',
      'message' => 'El mensaje se mostrará al destinatario después de que sigan el enlace. Se admite Markdown.'
    ]
  ],
  'Case' => [
    'fields' => [
      'name' => 'Nombre',
      'number' => 'Número',
      'status' => 'Estado',
      'account' => 'Cuenta',
      'contact' => 'Contacto',
      'contacts' => 'Contactos',
      'priority' => 'Prioridad',
      'type' => 'Tipo',
      'description' => 'Descripción',
      'inboundEmail' => 'Cuenta de correo electrónico grupal',
      'lead' => 'Posible cliente',
      'attachments' => 'Adjuntos',
      'originalEmail' => 'Original Email'
    ],
    'links' => [
      'inboundEmail' => 'Cuenta de correo electrónico grupal',
      'account' => 'Cuenta',
      'contact' => 'Contratos (principal)',
      'Contacts' => 'Contactos',
      'meetings' => 'Reuniones',
      'calls' => 'Llamadas',
      'tasks' => 'Tareas',
      'emails' => 'Correos',
      'articles' => 'Artículos de la base de conocimiento',
      'lead' => 'Posible cliente',
      'attachments' => 'Adjuntos'
    ],
    'options' => [
      'status' => [
        'New' => 'Nuevo',
        'Assigned' => 'Asignado',
        'Pending' => 'Pendiente',
        'Closed' => 'Cerrados',
        'Rejected' => 'Rechazado',
        'Duplicate' => 'Duplicar'
      ],
      'priority' => [
        'Low' => 'Baja',
        'Normal' => 'Normal',
        'High' => 'Alta',
        'Urgent' => 'Urgente'
      ],
      'type' => [
        'Question' => 'Pregunta',
        'Incident' => 'Incidente',
        'Problem' => 'Problema'
      ]
    ],
    'labels' => [
      'Create Case' => 'Crear ticket',
      'Close' => 'Cerrar',
      'Reject' => 'Rechazar',
      'Closed' => 'Cerrados',
      'Rejected' => 'Rechazado'
    ],
    'presetFilters' => [
      'open' => 'Abiertos',
      'closed' => 'Cerrados'
    ]
  ],
  'Contact' => [
    'fields' => [
      'name' => 'Nombre',
      'emailAddress' => 'Correo electrónico',
      'title' => 'Titulo de cuenta',
      'account' => 'Cuenta',
      'accounts' => 'Cuentas',
      'phoneNumber' => 'Teléfono',
      'accountType' => 'Tipo de Cuenta',
      'doNotCall' => 'No llamar',
      'address' => 'Dirección',
      'opportunityRole' => 'Rol de Oportunidad',
      'accountRole' => 'Título',
      'description' => 'Descripción',
      'campaign' => 'Campaña',
      'targetLists' => 'Lista de objetivos',
      'targetList' => 'Lista de objetivos',
      'portalUser' => 'Usuario del portal',
      'hasPortalUser' => 'Tiene usuario del portal',
      'originalLead' => 'Posible cliente de origen',
      'acceptanceStatus' => 'Estado de Aceptación',
      'accountIsInactive' => 'Cuenta inactiva',
      'acceptanceStatusMeetings' => 'Estado de aceptación (Reuniones)',
      'acceptanceStatusCalls' => 'Estado de aceptación (Llamadas)',
      'originalEmail' => 'Original Email'
    ],
    'links' => [
      'opportunities' => 'Oportunidades',
      'cases' => 'Tickets',
      'targetLists' => 'Lista de objetivos',
      'campaignLogRecords' => 'Registro de Campaña',
      'campaign' => 'Campaña',
      'account' => 'Cuentas (principal)',
      'accounts' => 'Cuentas',
      'casesPrimary' => 'Tickets (principal)',
      'tasksPrimary' => 'Tareas (ampliadas)',
      'opportunitiesPrimary' => 'Oportunidades (primaria)',
      'portalUser' => 'Usuario del portal',
      'originalLead' => 'Posible cliente de origen',
      'documents' => 'Documentos'
    ],
    'labels' => [
      'Create Contact' => 'Crear contacto'
    ],
    'options' => [
      'opportunityRole' => [
        '' => '',
        'Decision Maker' => 'Tomador de decisiones',
        'Evaluator' => 'Evaluador',
        'Influencer' => 'Factor de influencia'
      ]
    ],
    'presetFilters' => [
      'portalUsers' => 'Usuarios del portal',
      'notPortalUsers' => 'No son usuarios del portal',
      'accountActive' => 'Activo'
    ]
  ],
  'Document' => [
    'labels' => [
      'Create Document' => 'Crear documento',
      'Details' => 'Detalles'
    ],
    'fields' => [
      'name' => 'Nombre',
      'status' => 'Estado',
      'file' => 'Archivo',
      'type' => 'Tipo',
      'publishDate' => 'Fecha de publicación',
      'expirationDate' => 'Fecha de caducidad',
      'description' => 'Descripción',
      'accounts' => 'Cuentas',
      'folder' => 'Carpeta'
    ],
    'links' => [
      'accounts' => 'Cuentas',
      'opportunities' => 'Oportunidades',
      'folder' => 'Carpeta',
      'leads' => 'Posibles clientes',
      'contacts' => 'Contactos'
    ],
    'options' => [
      'status' => [
        'Active' => 'Activo',
        'Draft' => 'Borrador',
        'Expired' => 'Expirado',
        'Canceled' => 'Cancelado'
      ],
      'type' => [
        '' => 'Ninguno',
        'Contract' => 'Contrato',
        'NDA' => 'NDA',
        'EULA' => 'EULA',
        'License Agreement' => 'Contrato de licencia'
      ]
    ],
    'presetFilters' => [
      'active' => 'Activo',
      'draft' => 'Borrador'
    ]
  ],
  'DocumentFolder' => [
    'labels' => [
      'Create DocumentFolder' => 'Crear carpeta de documentos',
      'Manage Categories' => 'Administrar carpetas',
      'Documents' => 'Documentos'
    ],
    'links' => [
      'documents' => 'Documentos'
    ]
  ],
  'EmailQueueItem' => [
    'fields' => [
      'name' => 'Nombre',
      'status' => 'Estado',
      'target' => 'Objetivo',
      'sentAt' => 'Fecha de envío',
      'attemptCount' => 'Intentos',
      'emailAddress' => 'Correo electrónico',
      'massEmail' => 'Correo masivo',
      'isTest' => 'Es una prueba'
    ],
    'links' => [
      'target' => 'Objetivo',
      'massEmail' => 'Correo masivo'
    ],
    'options' => [
      'status' => [
        'Pending' => 'Pendiente',
        'Sent' => 'Enviado',
        'Failed' => 'Falló',
        'Sending' => 'Enviando'
      ]
    ],
    'presetFilters' => [
      'pending' => 'Pendiente',
      'sent' => 'Enviado',
      'failed' => 'Falló'
    ]
  ],
  'KnowledgeBaseArticle' => [
    'labels' => [
      'Create KnowledgeBaseArticle' => 'Crear artículo',
      'Any' => 'Cualquiera',
      'Send in Email' => 'Enviar por correo',
      'Move Up' => 'Mover arriba',
      'Move Down' => 'Mover abajo',
      'Move to Top' => 'Mover al inicio',
      'Move to Bottom' => 'Mover al final'
    ],
    'fields' => [
      'name' => 'Nombre',
      'status' => 'Estado',
      'type' => 'Tipo',
      'attachments' => 'Adjuntos',
      'publishDate' => 'Fecha de publicación',
      'expirationDate' => 'Fecha de caducidad',
      'description' => 'Descripción',
      'body' => 'Cuerpo',
      'categories' => 'Categorías',
      'language' => 'Idioma',
      'portals' => 'Portales'
    ],
    'links' => [
      'cases' => 'Tickets',
      'opportunities' => 'Oportunidades',
      'categories' => 'Categorías',
      'portals' => 'Portales'
    ],
    'options' => [
      'status' => [
        'In Review' => 'En revisión',
        'Draft' => 'Borrador',
        'Archived' => 'Archivado',
        'Published' => 'Publicado'
      ],
      'type' => [
        'Article' => 'Artículo'
      ]
    ],
    'tooltips' => [
      'portals' => 'El artículo estará disponible solo en los portales especificados.'
    ],
    'presetFilters' => [
      'published' => 'Publicado'
    ]
  ],
  'KnowledgeBaseCategory' => [
    'labels' => [
      'Create KnowledgeBaseCategory' => 'Crear categoría',
      'Manage Categories' => 'Administrar categorías',
      'Articles' => 'Artículos'
    ],
    'links' => [
      'articles' => 'Artículos'
    ]
  ],
  'Lead' => [
    'labels' => [
      'Converted To' => 'Convertido a',
      'Create Lead' => 'Crear posible cliente',
      'Convert' => 'Convertir',
      'convert' => 'convertir'
    ],
    'fields' => [
      'name' => 'Nombre',
      'emailAddress' => 'Correo electrónico',
      'title' => 'Título',
      'website' => 'Sitio web',
      'phoneNumber' => 'Teléfono',
      'accountName' => 'Nombre de la cuenta',
      'doNotCall' => 'No llamar',
      'address' => 'Dirección',
      'status' => 'Estado',
      'source' => 'Toma de contacto',
      'opportunityAmount' => 'Costo de oportunidad',
      'opportunityAmountConverted' => 'Costo de oportunidad (convertido)',
      'description' => 'Descripción',
      'createdAccount' => 'Cuenta',
      'createdContact' => 'Contacto',
      'createdOpportunity' => 'Oportunidad',
      'convertedAt' => 'Convertido en',
      'campaign' => 'Campaña',
      'targetLists' => 'Listas de objetivos',
      'targetList' => 'Lista de objetivos',
      'industry' => 'Industria',
      'acceptanceStatus' => 'Estado de aceptación',
      'opportunityAmountCurrency' => 'Moneda del costo de oportunidad',
      'acceptanceStatusMeetings' => 'Estado de aceptación (Reuniones)',
      'acceptanceStatusCalls' => 'Estado de aceptación (Llamadas)',
      'originalEmail' => 'Original Email'
    ],
    'links' => [
      'targetLists' => 'Lista de objetivos',
      'campaignLogRecords' => 'Registros de la campaña',
      'campaign' => 'Campaña',
      'createdAccount' => 'Cuenta',
      'createdContact' => 'Contacto',
      'createdOpportunity' => 'Oportunidad',
      'cases' => 'Tickets',
      'documents' => 'Documentos'
    ],
    'options' => [
      'status' => [
        'New' => 'Nuevo',
        'Assigned' => 'Asignado',
        'In Process' => 'En proceso',
        'Converted' => 'Convertidos',
        'Recycled' => 'Reciclado',
        'Dead' => 'Muerto'
      ],
      'source' => [
        'Call' => 'Llamada',
        'Email' => 'Correo electrónico',
        'Existing Customer' => 'Cliente Existente',
        'Partner' => 'Socio',
        'Public Relations' => 'Relaciones Públicas',
        'Web Site' => 'Sitio web',
        'Campaign' => 'Campaña',
        'Other' => 'Otro'
      ]
    ],
    'presetFilters' => [
      'active' => 'Activo',
      'actual' => 'Actuales',
      'converted' => 'Convertidos'
    ]
  ],
  'MassEmail' => [
    'fields' => [
      'name' => 'Nombre',
      'status' => 'Estado',
      'storeSentEmails' => 'Almacenar correos enviados',
      'startAt' => 'Fecha de inicio',
      'fromAddress' => 'De (email)',
      'fromName' => 'De (nombre):',
      'replyToAddress' => 'Responder a (dirección)',
      'replyToName' => 'Responder a (nombre)',
      'campaign' => 'Campaña',
      'emailTemplate' => 'Plantilla de correo',
      'inboundEmail' => 'Cuenta de correo',
      'targetLists' => 'Lista de objetivos',
      'excludingTargetLists' => 'Lista de objetivos excluídos',
      'optOutEntirely' => 'Dar de baja completamente',
      'smtpAccount' => 'Cuenta SMTP'
    ],
    'links' => [
      'targetLists' => 'Lista de objetivos',
      'excludingTargetLists' => 'Lista de objetivos excluídos',
      'queueItems' => 'Elementos en cola',
      'campaign' => 'Campaña',
      'emailTemplate' => 'Plantilla de correo',
      'inboundEmail' => 'Cuenta de correo'
    ],
    'options' => [
      'status' => [
        'Draft' => 'Borrador',
        'Pending' => 'Pendiente',
        'In Process' => 'En proceso',
        'Complete' => 'Completada',
        'Canceled' => 'Cancelado',
        'Failed' => 'Falló'
      ]
    ],
    'labels' => [
      'Create MassEmail' => 'Crear correo masivo',
      'Send Test' => 'Enviar prueba',
      'System SMTP' => 'Sistema SMTP',
      'system' => 'sistema',
      'group' => 'grupo'
    ],
    'messages' => [
      'selectAtLeastOneTarget' => 'Seleccione al menos un objetivo.',
      'testSent' => 'Se supone que el/los email/s de preuebas fueron enviados'
    ],
    'tooltips' => [
      'optOutEntirely' => 'Las direcciones de correo de los destinatarios que se desuscriban serán marcadas como dadas de baja y no van a recibir ningún correo masivo.',
      'targetLists' => 'Los objetivos que deben recibir los mensajes.',
      'excludingTargetLists' => 'Los objetivos que no deben recibir mensajes.',
      'storeSentEmails' => 'Los correos se almacenarán en el CRM.'
    ],
    'presetFilters' => [
      'actual' => 'Actuales',
      'complete' => 'Completo'
    ]
  ],
  'Meeting' => [
    'fields' => [
      'name' => 'Nombre',
      'parent' => 'Padre',
      'status' => 'Estado',
      'dateStart' => 'Fecha de comienzo',
      'dateEnd' => 'Fecha de finalización',
      'duration' => 'Duración',
      'description' => 'Descripción',
      'users' => 'Usuarios',
      'contacts' => 'Contactos',
      'leads' => 'Posibles clientes',
      'reminders' => 'Recordatorios',
      'account' => 'Cuenta',
      'acceptanceStatus' => 'Estado de aceptación',
      'dateStartDate' => 'Fecha de inicio (todo el día)',
      'dateEndDate' => 'Fecha de finalización (todo el día)',
      'isAllDay' => 'Es todo el día',
      'sourceEmail' => 'Source Email',
      'Acceptance' => 'Aceptación'
    ],
    'links' => [],
    'options' => [
      'status' => [
        'Planned' => 'Planeadas',
        'Held' => 'Celebradas',
        'Not Held' => 'Sin celebrar'
      ],
      'acceptanceStatus' => [
        'None' => 'Ninguno',
        'Accepted' => 'Aceptado',
        'Declined' => 'Rechazado',
        'Tentative' => 'Tentativa'
      ]
    ],
    'massActions' => [
      'setHeld' => 'Marcar como celebrada',
      'setNotHeld' => 'Marcar como No celebrada'
    ],
    'labels' => [
      'Create Meeting' => 'Crear reunión',
      'Set Held' => 'Marcar como celebrada',
      'Set Not Held' => 'Marcar como No celebrada',
      'Send Invitations' => 'Enviar Invitaciones',
      'Send Cancellation' => 'Send Cancellation',
      'on time' => 'a tiempo',
      'before' => 'antes',
      'All-Day' => 'Todo el día',
      'Acceptance' => 'Acceptance'
    ],
    'presetFilters' => [
      'planned' => 'Planeadas',
      'held' => 'Celebradas',
      'todays' => 'De hoy'
    ],
    'messages' => [
      'sendInvitationsToSelectedAttendees' => 'Invitation emails will be sent to the selected attendees.',
      'sendCancellationsToSelectedAttendees' => 'Cancellation emails will be sent to the selected attendees.',
      'selectAcceptanceStatus' => 'Establece tu estado de aceptación.',
      'nothingHasBeenSent' => 'No se ha enviado nada'
    ]
  ],
  'Opportunity' => [
    'fields' => [
      'name' => 'Nombre',
      'account' => 'Cuenta',
      'stage' => 'Etapa de ventas',
      'amount' => 'Ingresos esperados',
      'probability' => 'Probabilidad de ganar (%)',
      'leadSource' => 'Toma de contacto del posible cliente',
      'doNotCall' => 'No llamar',
      'closeDate' => 'Fecha esperada de cierre',
      'contacts' => 'Contactos',
      'contact' => 'Contacto (principal)',
      'description' => 'Descripción',
      'amountConverted' => 'Cantidad (convertido)',
      'amountWeightedConverted' => 'Cantidad Ponderada',
      'campaign' => 'Campaña',
      'originalLead' => 'Posible cliente de origen',
      'amountCurrency' => 'Monto de la Moneda',
      'contactRole' => 'Rol de contacto',
      'lastStage' => 'Última etapa'
    ],
    'links' => [
      'contacts' => 'Contactos',
      'contact' => 'Contacto (principal)',
      'documents' => 'Documentos',
      'campaign' => 'Campaña',
      'originalLead' => 'Posible cliente de origen'
    ],
    'options' => [
      'stage' => [
        'Prospecting' => 'Prospección',
        'Qualification' => 'Calificación',
        'Proposal' => 'Propuesta',
        'Negotiation' => 'Negociación',
        'Needs Analysis' => 'Análisis de necesidades',
        'Value Proposition' => 'Propuesta de valor',
        'Id. Decision Makers' => 'Identificar tomador de decisiones',
        'Perception Analysis' => 'Análisis de percepcion',
        'Proposal/Price Quote' => 'Propuesta/Presupuesto',
        'Negotiation/Review' => 'Negociación/Revisión',
        'Closed Won' => 'Cerrado ganado',
        'Closed Lost' => 'Cerrado perdido'
      ]
    ],
    'labels' => [
      'Create Opportunity' => 'Crear oportunidad'
    ],
    'presetFilters' => [
      'open' => 'Abiertos',
      'won' => 'Ganados',
      'lost' => 'Perdido'
    ]
  ],
  'TargetList' => [
    'fields' => [
      'name' => 'Nombre',
      'description' => 'Descripción',
      'entryCount' => 'Contador de entrada',
      'optedOutCount' => 'Contador de bajas',
      'campaigns' => 'Campañas',
      'endDate' => 'Fecha de finalización',
      'targetLists' => 'Lista de objetivos',
      'includingActionList' => 'Incluyendo',
      'excludingActionList' => 'Excluyendo',
      'targetStatus' => 'Estado del objetivo',
      'isOptedOut' => 'Se dieró de baja',
      'sourceCampaign' => 'Source Campaign'
    ],
    'links' => [
      'accounts' => 'Cuentas',
      'contacts' => 'Contactos',
      'leads' => 'Posibles clientes',
      'campaigns' => 'Campañas',
      'massEmails' => 'Correos masivos'
    ],
    'options' => [
      'type' => [
        'Email' => 'Correo electrónico',
        'Web' => 'Web',
        'Television' => 'Televisión',
        'Radio' => 'Radio',
        'Newsletter' => 'Boletín de noticias'
      ],
      'targetStatus' => [
        'Opted Out' => 'Se dieron de baja',
        'Listed' => 'Listados'
      ]
    ],
    'labels' => [
      'Create TargetList' => 'Crear una lista de objetivos',
      'Opted Out' => 'Se dieron de baja',
      'Cancel Opt-Out' => 'Cancelar darse de baja',
      'Opt-Out' => 'Darse de baja'
    ]
  ],
  'Task' => [
    'fields' => [
      'name' => 'Nombre',
      'parent' => 'Padre',
      'status' => 'Estado',
      'dateStart' => 'Fecha de comienzo',
      'dateEnd' => 'Fecha de vencimiento',
      'dateStartDate' => 'Fecha de Inicio (todo el día)',
      'dateEndDate' => 'Fecha de finalización (todo el día)',
      'priority' => 'Prioridad',
      'description' => 'Descripción',
      'isOverdue' => 'Atrasado',
      'account' => 'Cuenta',
      'dateCompleted' => 'Fecha de completado',
      'attachments' => 'Adjuntos',
      'reminders' => 'Recordatorios',
      'contact' => 'Contacto'
    ],
    'links' => [
      'attachments' => 'Adjuntos',
      'account' => 'Cuenta',
      'contact' => 'Contacto',
      'email' => 'Email'
    ],
    'options' => [
      'status' => [
        'Not Started' => 'Sin empezar',
        'Started' => 'Comenzado',
        'Completed' => 'Completado',
        'Canceled' => 'Cancelado',
        'Deferred' => 'Diferido'
      ],
      'priority' => [
        'Low' => 'Baja',
        'Normal' => 'Normal',
        'High' => 'Alta',
        'Urgent' => 'Urgente'
      ]
    ],
    'labels' => [
      'Create Task' => 'Crear tarea',
      'Complete' => 'Completada',
      'overdue' => 'atrasado'
    ],
    'presetFilters' => [
      'actual' => 'Actuales',
      'completed' => 'Completado',
      'deferred' => 'Diferido',
      'todays' => 'De hoy',
      'overdue' => 'Atrazadas'
    ],
    'nameOptions' => [
      'replyToEmail' => 'Reply to email'
    ]
  ]
];
